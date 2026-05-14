<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function subscriber_can_view_available_plans()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $plans = SubscriptionPlan::factory()->count(3)->create();

        $response = $this->actingAs($subscriber->user)
            ->get('/subscriber/subscription/plans');

        $response->assertStatus(200)
            ->assertViewIs('subscriber.subscription.plans');
    }

    /** @test */
    public function subscriber_can_purchase_subscription_plan()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $plan = SubscriptionPlan::factory()->create([
            'price' => 100.00,
        ]);

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/subscription/purchase', [
                'plan_id' => $plan->id,
                'payment_method' => 'bank_transfer',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'redirect_url' => route('subscriber.payment.checkout', $plan->id),
            ]);

        $this->assertDatabaseHas('payments', [
            'user_id' => $subscriber->id,
            'subscription_plan_id' => $plan->id,
            'amount' => 100.00,
            'payment_method' => 'bank_transfer',
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function subscriber_can_view_subscription_history()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        UserSubscription::factory()->count(3)->create([
            'user_id' => $subscriber->id,
        ]);

        $response = $this->actingAs($subscriber->user)
            ->get('/subscriber/subscription/history');

        $response->assertStatus(200)
            ->assertViewIs('subscriber.subscription.history');
    }

    /** @test */
    public function subscriber_can_renew_subscription()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $currentSubscription = UserSubscription::factory()->create([
            'user_id' => $subscriber->id,
            'end_date' => now()->addMonth(),
        ]);

        $newPlan = SubscriptionPlan::factory()->create();

        $response = $this->actingAs($subscriber->user)
            ->post("/subscriber/subscription/{$currentSubscription->id}/renew", [
                'plan_id' => $newPlan->id,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'subscription' => [
                    'user_id' => $subscriber->id,
                    'subscription_plan_id' => $newPlan->id,
                    'start_date' => $currentSubscription->end_date->addDay()->format('Y-m-d'),
                ],
            ]);
    }

    /** @test */
    public function subscriber_can_view_active_subscription()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $subscription = UserSubscription::factory()->create([
            'user_id' => $subscriber->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($subscriber->user)
            ->get('/subscriber/subscription');

        $response->assertStatus(200)
            ->assertViewIs('subscriber.subscription.index');
    }

    /** @test */
    public function subscription_validation_works()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/subscription/purchase', [
                'plan_id' => 'invalid',
                'payment_method' => 'invalid_method',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['plan_id', 'payment_method']);
    }

    /** @test */
    public function subscriber_cannot_purchase_without_active_account()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create(),
            'account_status' => 'inactive',
        ]);

        $plan = SubscriptionPlan::factory()->create();

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/subscription/purchase', [
                'plan_id' => $plan->id,
                'payment_method' => 'bank_transfer',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Subscriber cannot attend gym',
            ]);
    }

    /** @test */
    public function admin_can_create_subscription_plan()
    {
        $admin = $this->createAdmin();

        $planData = [
            'name' => 'Premium Plan',
            'description' => 'Premium gym membership',
            'price' => 150.00,
            'duration' => 1,
            'duration_type' => 'months',
            'session_count' => null, // unlimited
            'is_active' => true,
            'is_popular' => false,
            'includes_personal_training' => true,
            'includes_group_classes' => true,
            'includes_spa_access' => false,
        ];

        $response = $this->actingAs($admin->user)
            ->post('/admin/subscription-plans', $planData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Subscription plan created successfully',
            ]);

        $this->assertDatabaseHas('subscription_plans', [
            'name' => 'Premium Plan',
            'price' => 150.00,
        ]);
    }

    /** @test */
    public function admin_can_update_subscription_plan()
    {
        $admin = $this->createAdmin();
        $plan = SubscriptionPlan::factory()->create();

        $updateData = [
            'name' => 'Updated Premium Plan',
            'price' => 175.00,
        ];

        $response = $this->actingAs($admin->user)
            ->put("/admin/subscription-plans/{$plan->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Subscription plan updated successfully',
            ]);

        $this->assertDatabaseHas('subscription_plans', [
            'id' => $plan->id,
            'name' => 'Updated Premium Plan',
            'price' => 175.00,
        ]);
    }

    /** @test */
    public function admin_can_delete_subscription_plan()
    {
        $admin = $this->createAdmin();
        $plan = SubscriptionPlan::factory()->create();

        $response = $this->actingAs($admin->user)
            ->delete("/admin/subscription-plans/{$plan->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Subscription plan deleted successfully',
            ]);

        $this->assertDatabaseMissing('subscription_plans', [
            'id' => $plan->id,
        ]);
    }

    /** @test */
    public function subscription_plan_validation_works()
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin->user)
            ->post('/admin/subscription-plans', [
                'name' => '',
                'price' => 'invalid_price',
                'duration' => 0,
                'duration_type' => 'invalid_type',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name', 'price', 'duration', 'duration_type'
            ]);
    }

    /** @test */
    public function subscription_expiry_notification_is_sent()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        // Create subscription expiring in 7 days
        $subscription = UserSubscription::factory()->create([
            'user_id' => $subscriber->id,
            'end_date' => now()->addDays(7),
            'status' => 'active',
        ]);

        // Simulate the notification service call
        $this->mock(\App\Services\NotificationService::class)
            ->shouldReceive('sendSubscriptionExpiryNotification')
            ->once()
            ->with($subscriber);

        $this->artisan('subscriptions:notify-expiring');

        // Assert the mock was called
        $this->assertTrue(true);
    }

    /** @test */
    public function subscription_is_automatically_deactivated_on_expiry()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        // Create expired subscription
        $subscription = UserSubscription::factory()->create([
            'user_id' => $subscriber->id,
            'end_date' => now()->subDay(),
            'status' => 'active',
        ]);

        // Run the expiry processing command
        $this->artisan('subscriptions:process-expiry');

        $this->assertDatabaseHas('user_subscriptions', [
            'id' => $subscription->id,
            'status' => 'expired',
        ]);

        $this->assertDatabaseHas('subscribers', [
            'id' => $subscriber->id,
            'account_status' => 'expired',
        ]);
    }

    /** @test */
    public function subscription_sessions_are_deducted_correctly()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $plan = SubscriptionPlan::factory()->create([
            'session_count' => 10, // Limited sessions
        ]);

        $subscription = UserSubscription::factory()->create([
            'user_id' => $subscriber->id,
            'subscription_plan_id' => $plan->id,
            'remaining_sessions' => 10,
            'status' => 'active',
        ]);

        // Simulate attendance check-in
        $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        $this->assertDatabaseHas('user_subscriptions', [
            'id' => $subscription->id,
            'remaining_sessions' => 9, // Should be deducted by 1
        ]);
    }

    /** @test */
    public function unlimited_subscription_sessions_are_not_deducted()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $plan = SubscriptionPlan::factory()->create([
            'session_count' => null, // Unlimited sessions
        ]);

        $subscription = UserSubscription::factory()->create([
            'user_id' => $subscriber->id,
            'subscription_plan_id' => $plan->id,
            'remaining_sessions' => null,
            'status' => 'active',
        ]);

        // Simulate attendance check-in
        $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        $this->assertDatabaseHas('user_subscriptions', [
            'id' => $subscription->id,
            'remaining_sessions' => null, // Should remain null for unlimited
        ]);
    }

    /** @test */
    public function subscriber_cannot_attend_with_no_sessions_left()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $plan = SubscriptionPlan::factory()->create([
            'session_count' => 5, // Limited sessions
        ]);

        $subscription = UserSubscription::factory()->create([
            'user_id' => $subscriber->id,
            'subscription_plan_id' => $plan->id,
            'remaining_sessions' => 0, // No sessions left
            'status' => 'active',
        ]);

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'No remaining sessions',
            ]);
    }

    private function createAdmin()
    {
        return \App\Models\Admin::factory()->create([
            'user' => \App\Models\User::factory()->create()
        ]);
    }
}
