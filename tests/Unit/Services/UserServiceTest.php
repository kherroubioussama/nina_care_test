<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\Address;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    private UserService $userService;
    private UserRepositoryInterface $userRepository;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock the repository
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->userService = new UserService($this->userRepository);
    }

    public function test_can_get_user_by_id(): void
    {
        $user = User::factory()->create();
        
        $this->userRepository
            ->expects($this->once())
            ->method('find')
            ->with($user->id)
            ->willReturn($user);

        $result = $this->userService->getUserById($user->id);

        $this->assertEquals($user->id, $result->id);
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

        $user = User::factory()->create($userData);

        $this->userRepository
            ->expects($this->once())
            ->method('createWithAddress')
            ->with($userData, $addressData)
            ->willReturn($user);

        $result = $this->userService->createUser($userData, $addressData);

        $this->assertEquals($user->email, $result->email);
    }

    public function test_can_search_users(): void
    {
        $users = User::factory()->count(5)->create();
        $paginator = new LengthAwarePaginator($users, 5, 20, 1);

        $this->userRepository
            ->expects($this->once())
            ->method('search')
            ->with('john', 20)
            ->willReturn($paginator);

        $result = $this->userService->searchUsers('john');

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(5, $result->total());
    }

    public function test_can_delete_user(): void
    {
        $userId = 1;

        $this->userRepository
            ->expects($this->once())
            ->method('delete')
            ->with($userId)
            ->willReturn(true);

        $result = $this->userService->deleteUser($userId);

        $this->assertTrue($result);
    }

}
