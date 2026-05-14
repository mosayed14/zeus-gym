<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Admin;
use App\Models\Staff;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_login_with_valid_credentials()
    {
        $admin = Admin::factory()->create([
            'user' => User::factory()->create([
                'email' => 'admin@test.com',
                'password' => Hash::make('password'),
            ])
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'redirect_url' => route('admin.dashboard')
            ]);

        $this->assertAuthenticatedAs($admin->user);
    }

    /** @test */
    public function staff_can_login_with_valid_credentials()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create([
                'email' => 'staff@test.com',
                'password' => Hash::make('password'),
            ])
        ]);

        $response = $this->post('/login', [
            'email' => 'staff@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'redirect_url' => route('staff.dashboard')
            ]);

        $this->assertAuthenticatedAs($staff->user);
    }

    /** @test */
    public function subscriber_can_login_with_valid_credentials()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create([
                'email' => 'subscriber@test.com',
                'password' => Hash::make('password'),
            ])
        ]);

        $response = $this->post('/login', [
            'email' => 'subscriber@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'redirect_url' => route('subscriber.dashboard')
            ]);

        $this->assertAuthenticatedAs($subscriber->user);
    }

    /** @test */
    public function user_cannot_login_with_invalid_credentials()
    {
        User::factory()->create([
            'email' => 'test@test.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'test@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials'
            ]);

        $this->assertGuest();
    }

    /** @test */
    public function user_cannot_login_with_nonexistent_email()
    {
        $response = $this->post('/login', [
            'email' => 'nonexistent@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials'
            ]);

        $this->assertGuest();
    }

    /** @test */
    public function login_requires_email_and_password()
    {
        $response = $this->post('/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);

        $this->assertGuest();
    }

    /** @test */
    public function user_can_logout()
    {
        $user = User::factory()->create();
        
        $this->actingAs($user)
            ->post('/logout')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);

        $this->assertGuest();
    }

    /** @test */
    public function admin_cannot_access_subscriber_routes()
    {
        $admin = Admin::factory()->create([
            'user' => User::factory()->create()
        ]);

        $this->actingAs($admin->user)
            ->get('/subscriber/dashboard')
            ->assertStatus(403);
    }

    /** @test */
    public function staff_cannot_access_admin_routes()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create()
        ]);

        $this->actingAs($staff->user)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    /** @test */
    public function subscriber_cannot_access_staff_routes()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $this->actingAs($subscriber->user)
            ->get('/staff/dashboard')
            ->assertStatus(403);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_protected_routes()
    {
        $this->get('/admin/dashboard')
            ->assertRedirect('/login');

        $this->get('/staff/dashboard')
            ->assertRedirect('/login');

        $this->get('/subscriber/dashboard')
            ->assertRedirect('/login');
    }

    /** @test */
    public function user_can_register_as_subscriber()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'newsubscriber@test.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'phone' => '+1234567890',
            'birth_date' => '1990-01-01',
            'gender' => 'male',
            'address' => '123 Test Street',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'redirect_url' => route('subscriber.subscription.plans')
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'newsubscriber@test.com',
        ]);

        $this->assertDatabaseHas('subscribers', [
            'name' => 'Test User',
            'phone' => '+1234567890',
        ]);
    }

    /** @test */
    public function registration_validation_works()
    {
        $response = $this->post('/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '123',
            'password_confirmation' => '456',
            'phone' => '',
            'birth_date' => 'future-date',
            'gender' => 'invalid',
            'address' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name', 'email', 'password', 'phone', 'birth_date', 'gender', 'address'
            ]);
    }

    /** @test */
    public function session_is_regenerated_after_login()
    {
        $user = User::factory()->create([
            'password' => Hash::make('password'),
        ]);

        $sessionBefore = session()->getId();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $sessionAfter = session()->getId();

        $this->assertNotEquals($sessionBefore, $sessionAfter);
    }

    /** @test */
    public function user_can_access_current_user_info()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)
            ->get('/api/me')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_user_info()
    {
        $this->get('/api/me')
            ->assertStatus(401);
    }

    /** @test */
    public function password_change_works()
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword'),
        ]);

        $response = $this->actingAs($user)
            ->post('/api/change-password', [
                'current_password' => 'oldpassword',
                'new_password' => 'newpassword',
                'new_password_confirmation' => 'newpassword',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);

        $this->assertTrue(Hash::check('newpassword', $user->fresh()->password));
    }

    /** @test */
    public function password_change_validation_works()
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword'),
        ]);

        $response = $this->actingAs($user)
            ->post('/api/change-password', [
                'current_password' => 'wrongpassword',
                'new_password' => '123',
                'new_password_confirmation' => '456',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'current_password', 'new_password'
            ]);
    }
}
