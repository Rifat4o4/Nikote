<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $owner;
    protected User $driver;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('admin', 'web');
        Role::findOrCreate('owner', 'web');
        Role::findOrCreate('driver', 'web');

        $this->admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin.test@nikote.com',
            'phone' => '+8801700000000',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::ADMIN,
        ]);
        $this->admin->assignRole('admin');

        $this->owner = User::create([
            'name' => 'Space Owner',
            'email' => 'owner.test@nikote.com',
            'phone' => '+8801700000001',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::OWNER,
        ]);
        $this->owner->assignRole('owner');

        $this->driver = User::create([
            'name' => 'Car Driver',
            'email' => 'driver.test@nikote.com',
            'phone' => '+8801700000002',
            'password' => bcrypt('Password@123'),
            'role' => UserRole::DRIVER,
        ]);
        $this->driver->assignRole('driver');
    }

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/owner/dashboard')->assertRedirect(route('login'));
        $this->get('/my-bookings')->assertRedirect(route('login'));
    }

    public function test_driver_cannot_access_admin_or_owner_portal(): void
    {
        $this->actingAs($this->driver);

        $this->get('/my-bookings')->assertStatus(200);
        $this->get('/owner/dashboard')->assertStatus(403);
        $this->get('/admin')->assertStatus(403);
    }

    public function test_owner_cannot_access_admin_portal(): void
    {
        $this->actingAs($this->owner);

        $this->get('/owner/dashboard')->assertStatus(200);
        $this->get('/admin')->assertStatus(403);
    }

    public function test_admin_has_full_access(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin')->assertStatus(200);
        $this->get('/owner/dashboard')->assertStatus(200);
        $this->get('/my-bookings')->assertStatus(200);
    }

    public function test_user_registration_creates_driver_role(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'New Driver',
            'email' => 'newdriver@nikote.com',
            'phone' => '+8801799999999',
            'role' => 'driver',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
        ]);

        $response->assertRedirect(route('search'));
        $this->assertDatabaseHas('users', [
            'email' => 'newdriver@nikote.com',
            'role' => 'driver',
        ]);
    }
}
