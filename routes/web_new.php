<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Subscriber\SubscriberDashboardController;
use App\Http\Controllers\Subscriber\SubscriptionController;
use App\Http\Controllers\Subscriber\PaymentController as SubscriberPaymentController;
use App\Http\Controllers\Admin\SubscriberManagementController;
use App\Http\Controllers\Admin\StaffManagementController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Staff\StaffAttendanceController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    
    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    
    // Forgot password (to be implemented)
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    
    // Email verification (to be implemented)
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');
});

// Subscriber routes
Route::middleware(['auth', 'role:Subscriber'])->prefix('subscriber')->name('subscriber.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [SubscriberDashboardController::class, 'index'])->name('dashboard');
    
    // Profile management
    Route::get('/profile', [SubscriberDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [SubscriberDashboardController::class, 'updateProfile'])->name('profile.update');
    
    // Subscription management
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('/subscription/plans', [SubscriptionController::class, 'plans'])->name('subscription.plans');
    Route::post('/subscription/purchase', [SubscriptionController::class, 'purchase'])->name('subscription.purchase');
    
    // Payment management
    Route::get('/payment', [SubscriberPaymentController::class, 'index'])->name('payment.index');
    Route::get('/payment/checkout/{plan}', [SubscriberPaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/process', [SubscriberPaymentController::class, 'process'])->name('payment.process');
    Route::post('/payment/upload-screenshot', [SubscriberPaymentController::class, 'uploadScreenshot'])->name('payment.upload');
    
    // Attendance
    Route::get('/attendance', [SubscriberDashboardController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/check-in', [SubscriberDashboardController::class, 'checkIn'])->name('attendance.check-in');
    
    // QR Code / ID Card
    Route::get('/id-card', [SubscriberDashboardController::class, 'idCard'])->name('id-card');
    Route::get('/qr-code', [SubscriberDashboardController::class, 'qrCode'])->name('qr-code');
});

// Staff routes
Route::middleware(['auth', 'role:Staff'])->prefix('staff')->name('staff.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    
    // Profile management
    Route::get('/profile', [StaffDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [StaffDashboardController::class, 'updateProfile'])->name('profile.update');
    
    // Attendance
    Route::get('/attendance', [StaffAttendanceController::class, 'index'])->name('attendance');
    Route::post('/attendance/check-in', [StaffAttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [StaffAttendanceController::class, 'checkOut'])->name('attendance.check-out');
    
    // Salary
    Route::get('/salary', [StaffDashboardController::class, 'salary'])->name('salary');
    Route::get('/salary/history', [StaffDashboardController::class, 'salaryHistory'])->name('salary.history');
    
    // Performance
    Route::get('/performance', [StaffDashboardController::class, 'performance'])->name('performance');
});

// Admin routes
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/overview', [AdminDashboardController::class, 'overview'])->name('overview');
    
    // Profile management
    Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');
    
    // Subscriber management
    Route::prefix('subscribers')->name('subscribers.')->group(function () {
        Route::get('/', [SubscriberManagementController::class, 'index'])->name('index');
        Route::get('/create', [SubscriberManagementController::class, 'create'])->name('create');
        Route::post('/', [SubscriberManagementController::class, 'store'])->name('store');
        Route::get('/{subscriber}', [SubscriberManagementController::class, 'show'])->name('show');
        Route::get('/{subscriber}/edit', [SubscriberManagementController::class, 'edit'])->name('edit');
        Route::put('/{subscriber}', [SubscriberManagementController::class, 'update'])->name('update');
        Route::delete('/{subscriber}', [SubscriberManagementController::class, 'destroy'])->name('destroy');
        
        // Approval management
        Route::get('/pending', [SubscriberManagementController::class, 'pending'])->name('pending');
        Route::post('/{subscriber}/approve', [SubscriberManagementController::class, 'approve'])->name('approve');
        Route::post('/{subscriber}/reject', [SubscriberManagementController::class, 'reject'])->name('reject');
        
        // ID Card management
        Route::post('/{subscriber}/generate-card', [SubscriberManagementController::class, 'generateCard'])->name('generate-card');
        Route::post('/{subscriber}/regenerate-card', [SubscriberManagementController::class, 'regenerateCard'])->name('regenerate-card');
        Route::post('/{subscriber}/toggle-card', [SubscriberManagementController::class, 'toggleCard'])->name('toggle-card');
    });
    
    // Staff management
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/', [StaffManagementController::class, 'index'])->name('index');
        Route::get('/create', [StaffManagementController::class, 'create'])->name('create');
        Route::post('/', [StaffManagementController::class, 'store'])->name('store');
        Route::get('/{staff}', [StaffManagementController::class, 'show'])->name('show');
        Route::get('/{staff}/edit', [StaffManagementController::class, 'edit'])->name('edit');
        Route::put('/{staff}', [StaffManagementController::class, 'update'])->name('update');
        Route::delete('/{staff}', [StaffManagementController::class, 'destroy'])->name('destroy');
        
        // Attendance management
        Route::get('/{staff}/attendance', [StaffManagementController::class, 'attendance'])->name('attendance');
        Route::post('/{staff}/add-attendance', [StaffManagementController::class, 'addAttendance'])->name('add-attendance');
        
        // Salary management
        Route::get('/{staff}/salary', [StaffManagementController::class, 'salary'])->name('salary');
        Route::post('/{staff}/update-salary', [StaffManagementController::class, 'updateSalary'])->name('update-salary');
        Route::post('/{staff}/add-bonus', [StaffManagementController::class, 'addBonus'])->name('add-bonus');
    });
    
    // Payment management
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [AdminPaymentController::class, 'index'])->name('index');
        Route::get('/pending', [AdminPaymentController::class, 'pending'])->name('pending');
        Route::get('/{payment}', [AdminPaymentController::class, 'show'])->name('show');
        Route::post('/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('approve');
        Route::post('/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('reject');
        Route::post('/{payment}/edit', [AdminPaymentController::class, 'edit'])->name('edit');
        Route::post('/add-payment', [AdminPaymentController::class, 'addPayment'])->name('add');
    });
    
    // Attendance management
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/dashboard', [AttendanceController::class, 'dashboard'])->name('dashboard');
        Route::get('/subscribers', [AttendanceController::class, 'subscribers'])->name('subscribers');
        Route::get('/staff', [AttendanceController::class, 'staff'])->name('staff');
        Route::post('/scan', [AttendanceController::class, 'scan'])->name('scan');
        Route::post('/manual-check-in', [AttendanceController::class, 'manualCheckIn'])->name('manual-check-in');
    });
    
    // Reports and analytics
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
        Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
        Route::get('/subscriptions', [ReportController::class, 'subscriptions'])->name('subscriptions');
        Route::get('/staff-performance', [ReportController::class, 'staffPerformance'])->name('staff-performance');
        Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
    });
    
    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'settings'])->name('index');
        Route::put('/general', [AdminDashboardController::class, 'updateGeneralSettings'])->name('general');
        Route::put('/subscription', [AdminDashboardController::class, 'updateSubscriptionSettings'])->name('subscription');
        Route::put('/payment', [AdminDashboardController::class, 'updatePaymentSettings'])->name('payment');
        Route::put('/notification', [AdminDashboardController::class, 'updateNotificationSettings'])->name('notification');
    });
});
