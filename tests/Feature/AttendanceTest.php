<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Staff;
use App\Models\Subscriber;
use App\Models\StaffAttendance;
use App\Models\AttendanceLog;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function staff_can_check_in()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
            'work_start_time' => '09:00',
            'grace_period_minutes' => 15,
        ]);

        $response = $this->actingAs($staff->user)
            ->post('/staff/attendance/check-in');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Check-in successful',
            ]);

        $this->assertDatabaseHas('staff_attendance', [
            'staff_id' => $staff->id,
            'date' => now()->format('Y-m-d'),
            'check_in_time' => now()->format('H:i:s'),
            'status' => 'present',
        ]);
    }

    /** @test */
    public function staff_can_check_out()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
        ]);

        // First check in
        $this->actingAs($staff->user)
            ->post('/staff/attendance/check-in');

        // Then check out
        $response = $this->actingAs($staff->user)
            ->post('/staff/attendance/check-out');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Check-out successful',
            ]);

        $this->assertDatabaseHas('staff_attendance', [
            'staff_id' => $staff->id,
            'check_out_time' => now()->format('H:i:s'),
            'status' => 'completed',
        ]);
    }

    /** @test */
    public function staff_cannot_check_in_twice_same_day()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
        ]);

        // First check in
        $this->actingAs($staff->user)
            ->post('/staff/attendance/check-in');

        // Second check in should fail
        $response = $this->actingAs($staff->user)
            ->post('/staff/attendance/check-in');

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Already checked in today',
            ]);
    }

    /** @test */
    public function staff_cannot_check_out_without_check_in()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
        ]);

        $response = $this->actingAs($staff->user)
            ->post('/staff/attendance/check-out');

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'No check-in record found for today',
            ]);
    }

    /** @test */
    public function subscriber_can_check_in_with_active_subscription()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create(),
            'account_status' => 'active',
        ]);

        // Create active subscription
        $this->createActiveSubscription($subscriber);

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Check-in successful',
            ]);

        $this->assertDatabaseHas('attendance_logs', [
            'user_id' => $subscriber->id,
            'check_in_time' => now()->format('H:i:s'),
            'status' => 'checked_in',
        ]);
    }

    /** @test */
    public function subscriber_cannot_check_in_without_active_subscription()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create(),
            'account_status' => 'active',
        ]);

        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Subscriber cannot attend gym',
            ]);
    }

    /** @test */
    public function subscriber_cannot_check_in_twice_same_day()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create(),
            'account_status' => 'active',
        ]);

        $this->createActiveSubscription($subscriber);

        // First check in
        $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        // Second check in should fail
        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Subscriber already checked in today',
            ]);
    }

    /** @test */
    public function subscriber_can_check_out()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create(),
            'account_status' => 'active',
        ]);

        $this->createActiveSubscription($subscriber);

        // First check in
        $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-in');

        // Then check out
        $response = $this->actingAs($subscriber->user)
            ->post('/subscriber/attendance/check-out');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Check-out successful',
            ]);

        $this->assertDatabaseHas('attendance_logs', [
            'user_id' => $subscriber->id,
            'check_out_time' => now()->format('H:i:s'),
            'status' => 'completed',
        ]);
    }

    /** @test */
    public function staff_delay_is_calculated_correctly()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
            'work_start_time' => '09:00',
            'grace_period_minutes' => 15,
            'deduction_per_minute' => 5.00,
        ]);

        // Check in 30 minutes late
        $lateTime = Carbon::parse('09:30');
        
        $response = $this->actingAs($staff->user)
            ->post('/staff/attendance/check-in', [], [], [], [
                'HTTP_X_FORWARDED_FOR' => $lateTime->format('H:i:s'),
            ]);

        $response->assertStatus(200);

        $attendance = StaffAttendance::first();
        $this->assertEquals(15, $attendance->delay_minutes); // 30 - 15 grace period
        $this->assertEquals(75.00, $attendance->delay_deduction); // 15 * 5.00
    }

    /** @test */
    public function staff_can_mark_leave()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
        ]);

        $response = $this->actingAs($staff->user)
            ->post('/staff/attendance/mark-leave', [
                'leave_date' => now()->format('Y-m-d'),
                'leave_type' => 'sick',
                'reason' => 'Feeling unwell',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Leave marked successfully',
            ]);

        $this->assertDatabaseHas('staff_attendance', [
            'staff_id' => $staff->id,
            'date' => now()->format('Y-m-d'),
            'status' => 'sick',
            'notes' => 'Feeling unwell',
        ]);
    }

    /** @test */
    public function staff_can_view_attendance_history()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
        ]);

        // Create some attendance records
        StaffAttendance::factory()->count(5)->create([
            'staff_id' => $staff->id,
        ]);

        $response = $this->actingAs($staff->user)
            ->get('/staff/attendance');

        $response->assertStatus(200)
            ->assertViewIs('staff.attendance.index');
    }

    /** @test */
    public function subscriber_can_view_attendance_history()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create(),
        ]);

        // Create some attendance records
        AttendanceLog::factory()->count(5)->create([
            'user_id' => $subscriber->id,
        ]);

        $response = $this->actingAs($subscriber->user)
            ->get('/subscriber/attendance');

        $response->assertStatus(200)
            ->assertViewIs('subscriber.attendance.index');
    }

    /** @test */
    public function attendance_service_calculates_work_hours_correctly()
    {
        $service = new AttendanceService();
        
        $checkIn = Carbon::parse('09:00');
        $checkOut = Carbon::parse('17:30');
        
        $workHours = $this->invokePrivateMethod($service, 'calculateWorkHours', [$checkIn, $checkOut]);
        
        $this->assertEquals(8.5, $workHours);
    }

    /** @test */
    public function qr_code_scan_works_for_staff()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
            'employee_id' => 'EMP001',
        ]);

        $qrData = json_encode([
            'type' => 'staff',
            'id' => $staff->employee_id,
            'name' => $staff->name,
            'email' => $staff->email,
        ]);

        $response = $this->post('/api/attendance/scan', [
            'qr_data' => $qrData,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'staff',
                'action' => 'check_in',
            ]);
    }

    /** @test */
    public function qr_code_scan_works_for_subscriber()
    {
        $subscriber = Subscriber::factory()->create([
            'user' => User::factory()->create(),
            'member_id' => 'MEM001',
            'account_status' => 'active',
        ]);

        $this->createActiveSubscription($subscriber);

        $qrData = json_encode([
            'type' => 'member',
            'id' => $subscriber->member_id,
            'name' => $subscriber->name,
            'email' => $subscriber->email,
        ]);

        $response = $this->post('/api/attendance/scan', [
            'qr_data' => $qrData,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'subscriber',
            ]);
    }

    /** @test */
    public function invalid_qr_code_is_rejected()
    {
        $invalidQrData = json_encode([
            'type' => 'invalid',
            'id' => 'INVALID123',
        ]);

        $response = $this->post('/api/attendance/scan', [
            'qr_data' => $invalidQrData,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid QR code format',
            ]);
    }

    /** @test */
    public function staff_can_get_attendance_statistics()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
        ]);

        // Create attendance records
        StaffAttendance::factory()->count(10)->create([
            'staff_id' => $staff->id,
        ]);

        $response = $this->actingAs($staff->user)
            ->get('/api/staff/attendance/stats');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'stats' => [
                    'this_month' => [
                        'days_worked' => 10,
                        'total_hours' => 80.0, // Assuming 8 hours per day
                    ],
                ],
            ]);
    }

    /** @test */
    public function attendance_report_can_be_generated()
    {
        $staff = Staff::factory()->create([
            'user' => User::factory()->create(),
        ]);

        // Create attendance records for the month
        StaffAttendance::factory()->count(20)->create([
            'staff_id' => $staff->id,
            'date' => now()->subDays(rand(1, 30))->format('Y-m-d'),
        ]);

        $response = $this->actingAs($staff->user)
            ->post('/api/staff/attendance/report', [
                'start_date' => now()->startOfMonth()->format('Y-m-d'),
                'end_date' => now()->endOfMonth()->format('Y-m-d'),
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'report' => [
                    'period' => [
                        'start_date' => now()->startOfMonth()->format('Y-m-d'),
                        'end_date' => now()->endOfMonth()->format('Y-m-d'),
                        'total_days' => 20,
                    ],
                ],
            ]);
    }

    private function createActiveSubscription($subscriber)
    {
        $subscriber->subscriptions()->create([
            'subscription_plan_id' => 1,
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
        ]);
    }

    private function invokePrivateMethod($object, string $method, array $parameters)
    {
        $reflection = new \ReflectionClass($object);
        $method = $reflection->getMethod($method);
        $method->setAccessible(true);
        return $method->invokeArgs($object, $parameters);
    }
}
