<?php

namespace Tests\Unit\Repositories;

use App\Models\User;
use App\Models\Address;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class UserRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private UserRepository $userRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userRepository = new UserRepository();
    }
    
    public function test_can_find_user_by_id(): void
    {
        $user = User::factory()->create();

        $foundUser = $this->userRepository->find($user->id);

        $this->assertNotNull($foundUser);
        $this->assertEquals($user->id, $foundUser->id);
    }

    public function test_can_create_user(): void
    {
        $userData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
        ];

        $user = $this->userRepository->create($userData);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('John', $user->first_name);
        $this->assertDatabaseHas('users', $userData);
    }

    public function test_can_create_user_with_address(): void
    {
        $userData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
        ];

        $addressData = [
            'street' => '123 Main St',
            'city' => 'New York',
            'post_code' => '10001',
            'country' => 'USA',
        ];

        $user = $this->userRepository->createWithAddress($userData, $addressData);

        $this->assertInstanceOf(User::class, $user);
        $this->assertNotNull($user->address);
        $this->assertEquals('123 Main St', $user->address->street);
    }

    public function test_can_paginate_users(): void
    {
        User::factory()->count(25)->create();

        $paginator = $this->userRepository->paginate(10);

        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $paginator);
        $this->assertEquals(25, $paginator->total());
        $this->assertEquals(10, $paginator->perPage());
    }

    public function test_can_search_users(): void
    {
        User::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        User::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        $paginator = $this->userRepository->search('John', 10);

        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $paginator);
        $this->assertEquals(1, $paginator->total());
        $this->assertEquals('John', $paginator->first()->first_name);
    }

    public function test_cache_is_used_for_find_method(): void
    {
        $user = User::factory()->create();
        Address::factory()->create(['user_id' => $user->id]);
        
        // Create a mock cache store that supports tags
        $taggedCache = \Mockery::mock(\Illuminate\Cache\TaggedCache::class);
        
        // Mock the tags method to return our tagged cache mock
        Cache::shouldReceive('tags')
            ->once()
            ->with(['users'])
            ->andReturn($taggedCache);
            
        // Mock the remember method for the specific cache key
        $taggedCache->shouldReceive('remember')
            ->once()
            ->with(
                "user.with_address.{$user->id}", 
                3600, 
                \Mockery::type('Closure')
            )
            ->andReturnUsing(function ($key, $ttl, $callback) use ($user) {
                // Execute the callback to get the actual user
                return $callback();
            });

        $result = $this->userRepository->find($user->id, true);

        $this->assertEquals($user->id, $result->id);
        $this->assertNotNull($result->address);
    }

    public function test_cache_is_used_for_find_method_without_address(): void
    {
        $user = User::factory()->create();
        
        $taggedCache = \Mockery::mock(\Illuminate\Cache\TaggedCache::class);
        
        Cache::shouldReceive('tags')
            ->once()
            ->with(['users'])
            ->andReturn($taggedCache);
            
        $taggedCache->shouldReceive('remember')
            ->once()
            ->with(
                "user.{$user->id}", 
                3600, 
                \Mockery::type('Closure')
            )
            ->andReturnUsing(function ($key, $ttl, $callback) {
                return $callback();
            });

        $result = $this->userRepository->find($user->id, false);

        $this->assertEquals($user->id, $result->id);
        $this->assertNull($result->relationLoaded('address') ? $result->address : null);
    }

    public function test_cache_is_cleared_after_user_update(): void
    {
        $user = User::factory()->create();
        
        // Mock cache store and tagged cache for clearing
        $cacheStore = \Mockery::mock(\Illuminate\Contracts\Cache\Store::class);
        $cacheRepository = \Mockery::mock(\Illuminate\Cache\Repository::class);
        $taggedCache = \Mockery::mock(\Illuminate\Cache\TaggedCache::class);
        
        // Mock tags method for cache clearing
        Cache::shouldReceive('tags')
            ->times(3) // Called for each cache clear operation
            ->with(['users'])
            ->andReturn($taggedCache);
            
        $taggedCache->shouldReceive('forget')
            ->with("user.{$user->id}")
            ->once();
            
        $taggedCache->shouldReceive('forget')
            ->with("user.with_address.{$user->id}")
            ->once();
            
        $taggedCache->shouldReceive('flush')
            ->once(); // For clearUsersCache method

        $this->userRepository->update($user->id, [
            'first_name' => 'Updated',
            'last_name' => 'Name'
        ]);
    }
}
