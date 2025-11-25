<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Admin;
use App\Models\User;
use App\Models\Address;

class DashboardTest extends TestCase
{
    use RefreshDatabase;
    protected Admin $admin;
    protected function setUp(): void
    {
        parent::setUp();
        // Create admin user for authentication
        $this->admin = Admin::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admintest@nina.care',
            'password' => bcrypt('password'),
        ]);
        
        $this->actingAs($this->admin, 'admin');
    }

    public function test_admin_can_view_dashboard(): void
    {
        User::factory()->count(5)->create();

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('Dashboard')
                ->has('users.data', 5)
        );
    }

    public function test_admin_can_search_users(): void
    {
        $user1 = User::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        $user2 = User::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        $response = $this->get('/admin/users/search?q=John');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('Dashboard')
                ->has('users.data', 1)
                ->where('users.data.0.first_name', 'John')
        );
    }

    public function test_admin_can_view_user_details(): void
    {
        $user = User::factory()->create();
        Address::factory()->create(['user_id' => $user->id]);

        $response = $this->get("/admin/users/{$user->id}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('UserDetail')
                ->has('user')
                ->where('user.id', $user->id)
                ->has('user.address')
        );
    }

    public function test_admin_cannot_view_nonexistent_user(): void
    {
        $response = $this->get('/admin/users/9999');
        $response->assertStatus(404);
    }

    public function test_dashboard_pagination_works(): void
    {
        User::factory()->count(25)->create();

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('Dashboard')
                ->has('users.data', 20) // Default pagination
                ->has('users.links')
        );
    }

}
