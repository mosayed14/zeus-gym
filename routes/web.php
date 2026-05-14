<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\WebController;
use App\Http\Controllers\Account\DashboardController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Language switcher
Route::get('/language/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('language.switch');

// Authentication routes
Route::get('/login', [WebController::class, 'showLogin'])->name('login');
Route::post('/login', [WebController::class, 'login'])->name('login.submit');
Route::get('/register', [WebController::class, 'showRegister'])->name('register');
Route::post('/register', [WebController::class, 'register'])->name('register.submit');
Route::post('/logout', [WebController::class, 'logout'])->name('logout');

// Subscriber registration flow
Route::get('/subscriber/register', [App\Http\Controllers\Auth\SubscriberRegistrationController::class, 'showRegistration'])->name('subscriber.register');
Route::post('/subscriber/register', [App\Http\Controllers\Auth\SubscriberRegistrationController::class, 'register'])->name('subscriber.register.submit');
Route::get('/subscriber/payment/upload/{payment}', [App\Http\Controllers\Auth\SubscriberRegistrationController::class, 'showPaymentUpload'])->name('subscriber.payment.upload');
Route::post('/subscriber/payment/upload/{payment}', [App\Http\Controllers\Auth\SubscriberRegistrationController::class, 'uploadPaymentProof'])->name('subscriber.payment.upload.submit');
Route::get('/registration/pending', [App\Http\Controllers\Auth\SubscriberRegistrationController::class, 'showPendingStatus'])->name('registration.pending');
Route::post('/subscriber/check-status', [App\Http\Controllers\Auth\SubscriberRegistrationController::class, 'checkRegistrationStatus'])->name('subscriber.check-status');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/account', [DashboardController::class, 'index'])->name('account.dashboard');
    
    // Payment routes
    Route::get('/payment/checkout', [App\Http\Controllers\PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/process', [App\Http\Controllers\PaymentController::class, 'process'])->name('payment.process');
    Route::get('/payment/confirmation', [App\Http\Controllers\PaymentController::class, 'confirmation'])->name('payment.confirmation');
    Route::get('/admin/payment-requests', [App\Http\Controllers\PaymentController::class, 'paymentRequests'])->name('payment.requests');
    Route::post('/payment/approve/{id}', [App\Http\Controllers\PaymentController::class, 'approvePayment'])->name('payment.approve');
    Route::post('/payment/reject/{id}', [App\Http\Controllers\PaymentController::class, 'rejectPayment'])->name('payment.reject');
    
    // Subscription renewal route
    Route::post('/subscription/renew', [App\Http\Controllers\Subscriber\SubscriptionController::class, 'renew'])->name('subscription.renew');
    
    // Admin payment management (Admin, Super Admin, Reception)
    Route::middleware(['role:Admin|Super Admin|Reception'])->group(function () {
        Route::get('/admin/payment-requests', [App\Http\Controllers\PaymentController::class, 'paymentRequests'])->name('payment.requests');
        Route::post('/payment/approve/{id}', [App\Http\Controllers\PaymentController::class, 'approvePayment'])->name('payment.approve');
        Route::post('/payment/reject/{id}', [App\Http\Controllers\PaymentController::class, 'rejectPayment'])->name('payment.reject');
    });
    
    // Admin control panel routes (Admin and Super Admin only)
    Route::middleware(['role:Admin|Super Admin'])->group(function () {
        Route::get('/admin/overview', [App\Http\Controllers\Admin\AdminOverviewController::class, 'index'])->name('admin.overview');
        Route::get('/admin/command-center', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'index'])->name('admin.command-center');
        Route::get('/admin/command-center/live-attendance', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'getLiveAttendance'])->name('admin.command-center.live-attendance');
        Route::get('/admin/command-center/stats', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'getStats'])->name('admin.command-center.stats');
        Route::post('/admin/command-center/export-late-employees', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'exportLateEmployees'])->name('admin.command-center.export-late-employees');
        Route::post('/admin/command-center/approve-payment/{payment}', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'approvePayment'])->name('admin.command-center.approve-payment');
        Route::post('/admin/command-center/reject-payment/{payment}', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'rejectPayment'])->name('admin.command-center.reject-payment');
        Route::post('/admin/command-center/approve-registration/{user}', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'approveRegistration'])->name('admin.command-center.approve-registration');
        Route::get('/admin/command-center/system-health', [App\Http\Controllers\Admin\AdminCommandCenterController::class, 'getSystemHealth'])->name('admin.command-center.system-health');
        
        // Card management routes
        Route::get('/admin/card-management', [App\Http\Controllers\Admin\CardManagementController::class, 'index'])->name('admin.card-management');
        Route::post('/admin/card-management/update-card-id/{user}', [App\Http\Controllers\Admin\CardManagementController::class, 'updateCardId'])->name('admin.card-management.update-card-id');
        Route::post('/admin/card-management/update-fingerprint-id/{user}', [App\Http\Controllers\Admin\CardManagementController::class, 'updateFingerprintId'])->name('admin.card-management.update-fingerprint-id');
        Route::post('/admin/card-management/update-face-id/{user}', [App\Http\Controllers\Admin\CardManagementController::class, 'updateFaceId'])->name('admin.card-management.update-face-id');
        Route::post('/admin/card-management/remove-card-id/{user}', [App\Http\Controllers\Admin\CardManagementController::class, 'removeCardId'])->name('admin.card-management.remove-card-id');
        Route::post('/admin/card-management/remove-fingerprint-id/{user}', [App\Http\Controllers\Admin\CardManagementController::class, 'removeFingerprintId'])->name('admin.card-management.remove-fingerprint-id');
        Route::post('/admin/card-management/search', [App\Http\Controllers\Admin\CardManagementController::class, 'searchByCardId'])->name('admin.card-management.search');
        Route::post('/admin/card-management/generate-qr/{user}', [App\Http\Controllers\Admin\CardManagementController::class, 'generateQrCode'])->name('admin.card-management.generate-qr');
        Route::get('/admin/card-management/stats', [App\Http\Controllers\Admin\CardManagementController::class, 'getStats'])->name('admin.card-management.stats');

// Scanner routes for hardware integration
Route::post('/scanner/scan', [App\Http\Controllers\ScannerController::class, 'scan'])->name('scanner.scan');
Route::post('/scanner/checkout', [App\Http\Controllers\ScannerController::class, 'checkout'])->name('scanner.checkout');
Route::get('/scanner/status', [App\Http\Controllers\ScannerController::class, 'getStatus'])->name('scanner.status');
Route::post('/scanner/test', [App\Http\Controllers\ScannerController::class, 'test'])->name('scanner.test');
        
        Route::redirect('/admin/dashboard', '/admin/control-panel')->name('admin.dashboard');
        Route::get('/admin/dashboard-stats', [App\Http\Controllers\AdminController::class, 'getDashboardStats'])->name('admin.dashboard-stats');
        Route::get('/admin/overview/live-attendance', [App\Http\Controllers\Admin\AdminOverviewController::class, 'getLiveAttendance'])->name('admin.overview.live-attendance');
        Route::get('/admin/overview/stats', [App\Http\Controllers\Admin\AdminOverviewController::class, 'getStats'])->name('admin.overview.stats');
        Route::post('/admin/overview/export-late-employees', [App\Http\Controllers\Admin\AdminOverviewController::class, 'exportLateEmployees'])->name('admin.overview.export-late-employees');
        Route::get('/admin/control-panel', [App\Http\Controllers\AdminController::class, 'controlPanel'])->name('admin.control-panel');
        Route::post('/admin/home-content', [App\Http\Controllers\AdminController::class, 'updateHomeContent'])->name('admin.home-content.update');
        Route::post('/admin/pricing-plans', [App\Http\Controllers\AdminController::class, 'updatePricingPlans'])->name('admin.pricing-plans.update');
        Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'getUsers'])->name('admin.users');
        Route::post('/admin/users', [App\Http\Controllers\AdminController::class, 'saveUser'])->name('admin.users.save');
        Route::delete('/admin/users/{id}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.delete');
        Route::get('/admin/classes', [App\Http\Controllers\AdminController::class, 'getClasses'])->name('admin.classes');
        Route::post('/admin/classes', [App\Http\Controllers\AdminController::class, 'saveClass'])->name('admin.classes.save');
        Route::delete('/admin/classes/{id}', [App\Http\Controllers\AdminController::class, 'deleteClass'])->name('admin.classes.delete');
        Route::get('/admin/settings', [App\Http\Controllers\AdminController::class, 'getSettings'])->name('admin.settings');
        Route::post('/admin/settings', [App\Http\Controllers\AdminController::class, 'updateSettings'])->name('admin.settings.update');
        Route::get('/admin/notifications', [App\Http\Controllers\AdminController::class, 'getNotifications'])->name('admin.notifications');
        Route::get('/admin/reports', [App\Http\Controllers\AdminController::class, 'getReports'])->name('admin.reports');
        Route::get('/admin/user-approvals', [App\Http\Controllers\AdminController::class, 'userApprovals'])->name('admin.user-approvals');
        Route::post('/admin/users/approve/{id}', [App\Http\Controllers\AdminController::class, 'approveUser'])->name('admin.users.approve');
        Route::post('/admin/users/reject/{id}', [App\Http\Controllers\AdminController::class, 'rejectUser'])->name('admin.users.reject');
        Route::post('/admin/users/create-subscription', [App\Http\Controllers\AdminController::class, 'createSubscription'])->name('admin.users.create-subscription');
        Route::post('/admin/subscriptions/approve/{id}', [App\Http\Controllers\AdminController::class, 'approveSubscriptionRequest'])->name('admin.subscriptions.approve');
        Route::post('/admin/subscriptions/reject/{id}', [App\Http\Controllers\AdminController::class, 'rejectSubscriptionRequest'])->name('admin.subscriptions.reject');
        
        // Export routes
        Route::get('/admin/export/subscriptions', [App\Http\Controllers\ExportController::class, 'exportSubscriptionRequests'])->name('admin.export.subscriptions');
        Route::get('/admin/export/payments', [App\Http\Controllers\ExportController::class, 'exportPaymentRequests'])->name('admin.export.payments');
        Route::get('/admin/export/users', [App\Http\Controllers\ExportController::class, 'exportUsers'])->name('admin.export.users');
        
        // Payment management routes
        Route::post('/admin/edit-payment/{id}', [App\Http\Controllers\PaymentController::class, 'editPayment'])->name('admin.edit.payment');
        Route::post('/admin/add-payment', [App\Http\Controllers\PaymentController::class, 'addPayment'])->name('admin.add.payment');
        
        // Settings management routes
        Route::post('/admin/settings/save', [App\Http\Controllers\SettingsController::class, 'saveSettings'])->name('admin.settings.save');
        Route::get('/admin/settings', [App\Http\Controllers\SettingsController::class, 'getSettings'])->name('admin.settings.get');
        Route::get('/admin/announcement', [App\Http\Controllers\SettingsController::class, 'getCurrentAnnouncement'])->name('admin.announcement.current');
        
        // Training videos management routes (Admin/Super Admin only)
        Route::get('/admin/training-videos', [App\Http\Controllers\TrainingVideoController::class, 'manage'])->name('training-videos.manage');
        Route::get('/admin/training-videos/create', [App\Http\Controllers\TrainingVideoController::class, 'create'])->name('training-videos.create');
        
        // Subscription plans management routes (Admin/Super Admin only)
        Route::get('/admin/subscription-plans', [App\Http\Controllers\Admin\SubscriptionPlanController::class, 'index'])->name('admin.subscription-plans');
        Route::post('/admin/subscription-plans', [App\Http\Controllers\Admin\SubscriptionPlanController::class, 'store'])->name('admin.subscription-plans.store');
        Route::get('/admin/subscription-plans/{id}/edit', [App\Http\Controllers\Admin\SubscriptionPlanController::class, 'edit'])->name('admin.subscription-plans.edit');
        Route::post('/admin/subscription-plans/{id}', [App\Http\Controllers\Admin\SubscriptionPlanController::class, 'update'])->name('admin.subscription-plans.update');
        Route::delete('/admin/subscription-plans/{id}', [App\Http\Controllers\Admin\SubscriptionPlanController::class, 'destroy'])->name('admin.subscription-plans.destroy');
        Route::post('/admin/subscription-plans/{id}/toggle-status', [App\Http\Controllers\Admin\SubscriptionPlanController::class, 'toggleStatus'])->name('admin.subscription-plans.toggle-status');
        Route::post('/admin/subscription-plans/{id}/toggle-popular', [App\Http\Controllers\Admin\SubscriptionPlanController::class, 'togglePopular'])->name('admin.subscription-plans.toggle-popular');
        Route::post('/admin/training-videos', [App\Http\Controllers\TrainingVideoController::class, 'store'])->name('training-videos.store');
        Route::get('/admin/training-videos/{id}/edit', [App\Http\Controllers\TrainingVideoController::class, 'edit'])->name('training-videos.edit');
        Route::put('/admin/training-videos/{id}', [App\Http\Controllers\TrainingVideoController::class, 'update'])->name('training-videos.update');
        Route::delete('/admin/training-videos/{id}', [App\Http\Controllers\TrainingVideoController::class, 'destroy'])->name('training-videos.destroy');
        Route::post('/admin/training-videos/toggle-status/{id}', [App\Http\Controllers\TrainingVideoController::class, 'toggleStatus'])->name('training-videos.toggle-status');
        
        // Members management routes
        Route::get('/admin/members', [App\Http\Controllers\MembersController::class, 'index'])->name('admin.members');
        Route::post('/admin/login-as-user/{id}', [App\Http\Controllers\MembersController::class, 'loginAsUser'])->name('admin.login-as-user');
        Route::post('/admin/change-user-password/{id}', [App\Http\Controllers\MembersController::class, 'changeUserPassword'])->name('admin.change-user-password');
        Route::post('/admin/change-user-subscription/{id}', [App\Http\Controllers\MembersController::class, 'changeUserSubscription'])->name('admin.change-user-subscription');
        Route::post('/admin/toggle-user-status/{id}', [App\Http\Controllers\MembersController::class, 'toggleUserStatus'])->name('admin.toggle-user-status');
        Route::get('/admin/return-to-admin', [App\Http\Controllers\MembersController::class, 'returnToAdmin'])->name('admin.return-to-admin');
        
        // Staff management routes
        Route::get('/admin/staff', [App\Http\Controllers\StaffController::class, 'index'])->name('staff.index');
        Route::get('/admin/staff/create', [App\Http\Controllers\StaffController::class, 'create'])->name('staff.create');
        Route::post('/admin/staff', [App\Http\Controllers\StaffController::class, 'store'])->name('staff.store');
        Route::get('/admin/staff/{staff}', [App\Http\Controllers\StaffController::class, 'show'])->name('staff.show');
        Route::get('/admin/staff/{staff}/edit', [App\Http\Controllers\StaffController::class, 'edit'])->name('staff.edit');
        Route::put('/admin/staff/{staff}', [App\Http\Controllers\StaffController::class, 'update'])->name('staff.update');
        Route::delete('/admin/staff/{staff}', [App\Http\Controllers\StaffController::class, 'destroy'])->name('staff.destroy');
        Route::get('/admin/staff/attendance-dashboard', [App\Http\Controllers\StaffController::class, 'attendanceDashboard'])->name('staff.attendance-dashboard');
        Route::get('/admin/staff/attendance-report', [App\Http\Controllers\StaffController::class, 'attendanceReport'])->name('staff.attendance-report');
        
        // Expenses management
        Route::get('/admin/expenses', [App\Http\Controllers\Admin\ExpenseController::class, 'index'])->name('admin.expenses.index');
        Route::get('/admin/expenses/create', [App\Http\Controllers\Admin\ExpenseController::class, 'create'])->name('admin.expenses.create');
        Route::post('/admin/expenses', [App\Http\Controllers\Admin\ExpenseController::class, 'store'])->name('admin.expenses.store');
        Route::get('/admin/expenses/{expense}/edit', [App\Http\Controllers\Admin\ExpenseController::class, 'edit'])->name('admin.expenses.edit');
        Route::put('/admin/expenses/{expense}', [App\Http\Controllers\Admin\ExpenseController::class, 'update'])->name('admin.expenses.update');
        Route::delete('/admin/expenses/{expense}', [App\Http\Controllers\Admin\ExpenseController::class, 'destroy'])->name('admin.expenses.destroy');
        Route::post('/admin/expenses/categories', [App\Http\Controllers\Admin\ExpenseController::class, 'storeCategory'])->name('admin.expenses.categories.store');
        Route::delete('/admin/expenses/categories/{expenseCategory}', [App\Http\Controllers\Admin\ExpenseController::class, 'destroyCategory'])->name('admin.expenses.categories.destroy');

        // Profits routes
        Route::get('/admin/profits', [App\Http\Controllers\Admin\ProfitController::class, 'index'])->name('admin.profits.index');
        Route::post('/admin/profits/login', [App\Http\Controllers\Admin\ProfitController::class, 'login'])->name('admin.profits.login');
        Route::get('/admin/profits/show', [App\Http\Controllers\Admin\ProfitController::class, 'show'])->name('admin.profits.show');
        Route::post('/admin/profits/logout', [App\Http\Controllers\Admin\ProfitController::class, 'logout'])->name('admin.profits.logout');
        Route::get('/admin/subscriber-payments', [App\Http\Controllers\AdminController::class, 'subscriberPayments'])->name('admin.subscriber-payments');
        Route::post('/api/staff/attendance', [App\Http\Controllers\StaffController::class, 'processAttendance'])->name('staff.attendance.process');
        
        // Notification API routes
        Route::get('/api/notifications/unread-count', [App\Http\Controllers\Api\NotificationController::class, 'unreadCount'])->name('api.notifications.unread-count');
        Route::get('/api/notifications/recent', [App\Http\Controllers\Api\NotificationController::class, 'recent'])->name('api.notifications.recent');
        Route::post('/api/notifications/{id}/read', [App\Http\Controllers\Api\NotificationController::class, 'markAsRead'])->name('api.notifications.mark-read');
        Route::post('/api/notifications/mark-all-read', [App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead'])->name('api.notifications.mark-all-read');
    });
    
    // Training videos routes (all authenticated users)
    Route::get('/training-videos', [App\Http\Controllers\TrainingVideoController::class, 'index'])->name('training-videos.index');
    Route::get('/training-videos/{id}', [App\Http\Controllers\TrainingVideoController::class, 'show'])->name('training-videos.show');
    
    // Attendance scanner routes (all authenticated users)
    Route::get('/attendance-scanner', [App\Http\Controllers\Staff\StaffAttendanceController::class, 'scanner'])->name('attendance.scanner');
    
    // Support chat routes (all authenticated users)
    Route::post('/support/chat/conversation', [App\Http\Controllers\SupportChatController::class, 'getOrCreateConversation']);
    Route::post('/support/chat/send', [App\Http\Controllers\SupportChatController::class, 'sendMessage']);
    Route::get('/support/chat/messages/{conversationId}', [App\Http\Controllers\SupportChatController::class, 'getMessages']);

    // Admin support chat routes
    Route::middleware(['role:Admin|Super Admin'])->group(function () {
        Route::get('/admin/support-chats', [App\Http\Controllers\SupportChatController::class, 'adminIndex'])->name('admin.support-chats.index');
        Route::get('/admin/support-chats/{id}', [App\Http\Controllers\SupportChatController::class, 'adminConversation'])->name('admin.support-chats.show');
        Route::post('/admin/support-chats/{id}/reply', [App\Http\Controllers\SupportChatController::class, 'adminReply'])->name('admin.support-chats.reply');
        Route::post('/admin/support-chats/{id}/close', [App\Http\Controllers\SupportChatController::class, 'closeConversation'])->name('admin.support-chats.close');

        // AI responses management
        Route::get('/admin/ai-responses', [App\Http\Controllers\Admin\AiResponseController::class, 'index'])->name('admin.ai-responses.index');
        Route::post('/admin/ai-responses', [App\Http\Controllers\Admin\AiResponseController::class, 'store'])->name('admin.ai-responses.store');
        Route::get('/admin/ai-responses/{id}/edit', [App\Http\Controllers\Admin\AiResponseController::class, 'edit'])->name('admin.ai-responses.edit');
        Route::post('/admin/ai-responses/{id}', [App\Http\Controllers\Admin\AiResponseController::class, 'update'])->name('admin.ai-responses.update');
        Route::delete('/admin/ai-responses/{id}', [App\Http\Controllers\Admin\AiResponseController::class, 'destroy'])->name('admin.ai-responses.destroy');
    });

    // API endpoints for dashboard
    Route::prefix('api/account')->group(function () {
        Route::post('/profile', [DashboardController::class, 'updateProfile']);
        Route::get('/subscription', [DashboardController::class, 'getSubscription']);
        Route::get('/attendance', [DashboardController::class, 'getAttendance']);
        Route::get('/bookings', [DashboardController::class, 'getBookings']);
        Route::get('/payments', [DashboardController::class, 'getPayments']);
    });
});
