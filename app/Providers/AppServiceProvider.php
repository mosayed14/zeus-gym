<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Listen for user registration events
        \Illuminate\Support\Facades\Event::listen(['eloquent.created: App\Models\User'], function ($user) {
            if ($user->account_status === 'pending') {
                \App\Services\NotificationService::newUserRegistered($user);
            }
        });

        // Listen for payment events
        \Illuminate\Support\Facades\Event::listen(['eloquent.created: App\Models\Payment'], function ($payment) {
            \App\Services\NotificationService::newPayment($payment->user, $payment->amount, $payment->payment_method);
        });

        // Listen for subscription events
        \Illuminate\Support\Facades\Event::listen(['eloquent.created: App\Models\UserSubscription'], function ($subscription) {
            $plan = $subscription->subscriptionPlan;
            \App\Services\NotificationService::newSubscription($subscription->user, $plan?->name ?? 'N/A');
        });

        // Listen for attendance events
        \Illuminate\Support\Facades\Event::listen(['eloquent.created: App\Models\AttendanceLog'], function ($attendance) {
            $action = $attendance->check_out_time ? 'تسجيل خروج' : 'تسجيل دخول';
            \App\Services\NotificationService::attendanceScannerActivity($action, $attendance->user->email);
        });
    }
}
