<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function subscriber_can_create_payment_request()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);
        
        $plan = SubscriptionPlan::factory()->create([
            'price' => 100.00,
        ]);

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/payment/process', [
                'plan_id' => $plan->id,
                'payment_method' => 'bank_transfer',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'requires_upload' => true,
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
    public function subscriber_can_upload_payment_proof()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);
        
        $payment = Payment::factory()->create([
            'user_id' => $subscriber->id,
            'status' => 'pending',
        ]);

        $file = UploadedFile::fake()->image('payment_proof.jpg');

        $response = $this->actingAs($subscriber->user)
            ->post("/subscriber/payment/{$payment->id}/upload-proof", [
                'payment_proof' => $file,
                'transaction_reference' => 'TXN123456',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Payment proof uploaded successfully. Awaiting admin approval.',
            ]);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'payment_proof' => 'payment-proofs/' . $file->hashName(),
            'transaction_reference' => 'TXN123456',
            'status' => 'awaiting_approval',
        ]);
    }

    /** @test */
    public function admin_can_approve_payment()
    {
        $admin = $this->createAdmin();
        $payment = Payment::factory()->create([
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin->user)
            ->post("/admin/payment/{$payment->id}/approve", [
                'notes' => 'Payment verified and approved',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Payment approved successfully',
            ]);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'approved',
            'approved_at' => now(),
            'admin_notes' => 'Payment verified and approved',
        ]);
    }

    /** @test */
    public function admin_can_reject_payment()
    {
        $admin = $this->createAdmin();
        $payment = Payment::factory()->create([
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin->user)
            ->post("/admin/payment/{$payment->id}/reject", [
                'rejection_reason' => 'Invalid payment proof',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Payment rejected successfully',
            ]);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejection_reason' => 'Invalid payment proof',
        ]);
    }

    /** @test */
    public function subscriber_can_view_payment_history()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);
        
        Payment::factory()->count(5)->create([
            'user_id' => $subscriber->id,
        ]);

        $response = $this->actingAs($subscriber->user)
            ->get('/subscriber/payments');

        $response->assertStatus(200)
            ->assertViewIs('subscriber.payment.index');
    }

    /** @test */
    public function admin_can_view_all_payments()
    {
        $admin = $this->createAdmin();
        
        Payment::factory()->count(10)->create();

        $response = $this->actingAs($admin->user)
            ->get('/admin/payments');

        $response->assertStatus(200)
            ->assertViewIs('admin.payments.index');
    }

    /** @test */
    public function admin_can_view_pending_payments()
    {
        $admin = $this->createAdmin();
        
        Payment::factory()->count(5)->create([
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin->user)
            ->get('/admin/payments/pending');

        $response->assertStatus(200)
            ->assertViewIs('admin.payments.pending');
    }

    /** @test */
    public function payment_validation_works()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/payment/process', [
                'plan_id' => 'invalid',
                'payment_method' => 'invalid_method',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['plan_id', 'payment_method']);
    }

    /** @test */
    public function subscriber_cannot_upload_invalid_file()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);
        
        $payment = Payment::factory()->create([
            'user_id' => $subscriber->id,
            'status' => 'pending',
        ]);

        $file = UploadedFile::fake()->create('malicious.php', 100);

        $response = $this->actingAs($subscriber->user)
            ->post("/subscriber/payment/{$payment->id}/upload-proof", [
                'payment_proof' => $file,
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid file upload',
            ]);
    }

    /** @test */
    public function admin_can_bulk_approve_payments()
    {
        $admin = $this->createAdmin();
        
        $payments = Payment::factory()->count(3)->create([
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin->user)
            ->post('/admin/payments/bulk-approve', [
                'payment_ids' => $payments->pluck('id')->toArray(),
                'notes' => 'Bulk approval',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'approved_count' => 3,
                'failed_count' => 0,
            ]);

        foreach ($payments as $payment) {
            $this->assertDatabaseHas('payments', [
                'id' => $payment->id,
                'status' => 'approved',
            ]);
        }
    }

    /** @test */
    public function payment_statistics_are_calculated_correctly()
    {
        Payment::factory()->count(5)->create([
            'status' => 'approved',
            'amount' => 100.00,
        ]);

        Payment::factory()->count(3)->create([
            'status' => 'pending',
            'amount' => 50.00,
        ]);

        $response = $this->get('/api/payments/statistics');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'stats' => [
                    'total_revenue' => 500.00, // 5 * 100
                    'pending_payments' => 3,
                    'approved_payments' => 5,
                ],
            ]);
    }

    /** @test */
    public function subscriber_can_download_payment_receipt()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);
        
        $payment = Payment::factory()->create([
            'user_id' => $subscriber->id,
            'status' => 'approved',
        ]);

        $response = $this->actingAs($subscriber->user)
            ->get("/subscriber/payment/{$payment->id}/receipt");

        $response->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function subscriber_cannot_download_receipt_for_pending_payment()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create()
        ]);
        
        $payment = Payment::factory()->create([
            'user_id' => $subscriber->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($subscriber->user)
            ->get("/subscriber/payment/{$payment->id}/receipt");

        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_export_payments()
    {
        $admin = $this->createAdmin();
        
        Payment::factory()->count(5)->create();

        $response = $this->actingAs($admin->user)
            ->get('/admin/payments/export?format=csv');

        $response->assertStatus(200)
            ->assertHeader('content-type', 'text/csv');
    }

    private function createAdmin()
    {
        return \App\Models\Admin::factory()->create([
            'user' => \App\Models\User::factory()->create()
        ]);
    }
}
