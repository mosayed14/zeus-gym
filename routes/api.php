<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ClassController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\StaffAttendanceController;
use App\Http\Controllers\Api\TrainerController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/subscriptions/plans', [SubscriptionController::class, 'getPlans']);

// Public content routes (no authentication required)
Route::get('/trainers', [TrainerController::class, 'index']);
Route::get('/trainers/{id}', [TrainerController::class, 'show']);
Route::get('/trainers/specialization/{specialization}', [TrainerController::class, 'getBySpecialization']);

// Notification routes
Route::get('/notifications', [NotificationController::class, 'index']);
Route::get('/notifications/recent', [NotificationController::class, 'recent']);
Route::get('/notifications/check', [NotificationController::class, 'checkNew']);
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);

Route::get('/videos', [VideoController::class, 'index']);
Route::get('/videos/{id}', [VideoController::class, 'show']);
Route::get('/videos/category/{category}', [VideoController::class, 'getByCategory']);
Route::get('/videos/categories', [VideoController::class, 'getCategories']);
Route::get('/videos/featured', [VideoController::class, 'getFeatured']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    
    // Attendance routes
    Route::post('/attendance/scan', [AttendanceController::class, 'scan']);
    Route::post('/attendance/fingerprint', [AttendanceController::class, 'fingerprintScan']);
    Route::get('/attendance/user/{userId?}', [AttendanceController::class, 'getUserAttendance']);
    Route::get('/attendance/today', [AttendanceController::class, 'getTodayAttendance']);
    Route::get('/attendance/stats', [AttendanceController::class, 'getAttendanceStats']);
    Route::post('/attendance/manual-check-in', [AttendanceController::class, 'manualCheckIn']);
    
    // Staff attendance routes
    Route::post('/staff-attendance/check-in', [StaffAttendanceController::class, 'checkIn']);
    Route::post('/staff-attendance/check-out', [StaffAttendanceController::class, 'checkOut']);
    Route::get('/staff-attendance', [StaffAttendanceController::class, 'getAttendance']);
    Route::get('/staff-attendance/late-staff', [StaffAttendanceController::class, 'getLateStaff']);
    Route::get('/staff-attendance/stats', [StaffAttendanceController::class, 'getStats']);
    Route::post('/staff-attendance/mark-leave', [StaffAttendanceController::class, 'markLeave']);
    
    // Classes routes
    Route::get('/classes', [ClassController::class, 'index']);
    Route::get('/classes/{id}', [ClassController::class, 'show']);
    
    // Bookings routes
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::put('/bookings/{id}', [BookingController::class, 'update']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);
    
        
    // Payment routes (member can view their own payments)
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::post('/payments', [PaymentController::class, 'store']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);
    
    // Admin/Staff protected routes
    Route::middleware('permission:view-dashboard')->group(function () {
        Route::get('/dashboard/stats', [DashboardController::class, 'getStats']);
        Route::get('/dashboard/quick-stats', [DashboardController::class, 'getQuickStats']);
        Route::get('/dashboard/system-health', [DashboardController::class, 'getSystemHealth']);
    });
    
    // Subscription management (Admin only)
    Route::middleware('permission:create-subscription-plans')->group(function () {
        Route::post('/subscriptions/plans', [SubscriptionController::class, 'createPlan']);
    });
    
    Route::middleware('permission:edit-subscription-plans')->group(function () {
        Route::put('/subscriptions/plans/{id}', [SubscriptionController::class, 'updatePlan']);
    });
    
    Route::middleware('permission:delete-subscription-plans')->group(function () {
        Route::delete('/subscriptions/plans/{id}', [SubscriptionController::class, 'deletePlan']);
    });
    
    // User subscription management (Admin only)
    Route::middleware('permission:view-user-subscriptions')->group(function () {
        Route::get('/subscriptions/users/{userId?}', [SubscriptionController::class, 'getUserSubscriptions']);
        Route::get('/subscriptions/stats', [SubscriptionController::class, 'getSubscriptionStats']);
        Route::get('/subscriptions/expired', [SubscriptionController::class, 'getExpiredSubscriptions']);
    });
    
    Route::middleware('permission:create-user-subscriptions')->group(function () {
        Route::post('/subscriptions/users', [SubscriptionController::class, 'createUserSubscription']);
    });
    
    Route::middleware('permission:edit-user-subscriptions')->group(function () {
        Route::put('/subscriptions/users/{id}', [SubscriptionController::class, 'updateUserSubscription']);
        Route::post('/subscriptions/{id}/renew', [SubscriptionController::class, 'renewSubscription']);
    });
    
    Route::middleware('permission:approve-subscriptions')->group(function () {
        Route::post('/subscriptions/{id}/approve', [SubscriptionController::class, 'approveSubscription']);
    });
    
    // Payment management (Admin only)
    Route::middleware('permission:approve-payments')->group(function () {
        Route::post('/payments/{id}/approve', [PaymentController::class, 'approve']);
    });
    
    Route::middleware('permission:reject-payments')->group(function () {
        Route::post('/payments/{id}/reject', [PaymentController::class, 'reject']);
    });
    
    // Class management (Admin only)
    Route::middleware('permission:create-classes')->group(function () {
        Route::post('/classes', [ClassController::class, 'store']);
    });
    
    Route::middleware('permission:edit-classes')->group(function () {
        Route::put('/classes/{id}', [ClassController::class, 'update']);
    });
    
    Route::middleware('permission:delete-classes')->group(function () {
        Route::delete('/classes/{id}', [ClassController::class, 'destroy']);
    });
    
    // Trainer management (Admin only)
    Route::middleware('permission:manage-trainers')->group(function () {
        Route::post('/trainers', [TrainerController::class, 'store']);
        Route::put('/trainers/{id}', [TrainerController::class, 'update']);
        Route::delete('/trainers/{id}', [TrainerController::class, 'destroy']);
        Route::get('/trainers/stats', [TrainerController::class, 'getStats']);
        Route::post('/trainers/{id}/toggle-status', [TrainerController::class, 'toggleStatus']);
    });
    
    // Video management (Admin only)
    Route::middleware('permission:manage-videos')->group(function () {
        Route::post('/videos', [VideoController::class, 'store']);
        Route::put('/videos/{id}', [VideoController::class, 'update']);
        Route::delete('/videos/{id}', [VideoController::class, 'destroy']);
        Route::get('/videos/stats', [VideoController::class, 'getStats']);
        Route::post('/videos/{id}/toggle-status', [VideoController::class, 'toggleStatus']);
    });
    
    // Staff attendance management (Admin/Staff only)
    Route::middleware('permission:view-staff-attendance')->group(function () {
        Route::get('/staff-attendance', [StaffAttendanceController::class, 'getAttendance']);
        Route::get('/staff-attendance/late-staff', [StaffAttendanceController::class, 'getLateStaff']);
        Route::get('/staff-attendance/stats', [StaffAttendanceController::class, 'getStats']);
    });
    
    Route::middleware('permission:manage-staff-attendance')->group(function () {
        Route::post('/staff-attendance/check-in', [StaffAttendanceController::class, 'checkIn']);
        Route::post('/staff-attendance/check-out', [StaffAttendanceController::class, 'checkOut']);
        Route::post('/staff-attendance/mark-leave', [StaffAttendanceController::class, 'markLeave']);
    });
});
