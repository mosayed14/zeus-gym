<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // Skip redirect if already on the correct route
        $currentRoute = $request->route()->getName();
        
        if ($this->isOnCorrectRoute($user, $currentRoute)) {
            return $next($request);
        }

        // Redirect based on user role
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isStaff()) {
            return redirect()->route('staff.dashboard');
        }

        if ($user->isSubscriber()) {
            return redirect()->route('subscriber.dashboard');
        }

        // Fallback for users without proper roles
        Auth::logout();
        return redirect()->route('login')->with('error', 'Your account does not have proper permissions. Please contact administrator.');
    }

    /**
     * Check if user is already on the correct route for their role.
     */
    private function isOnCorrectRoute($user, string $routeName): bool
    {
        if ($user->isAdmin() && str_starts_with($routeName, 'admin.')) {
            return true;
        }

        if ($user->isStaff() && str_starts_with($routeName, 'staff.')) {
            return true;
        }

        if ($user->isSubscriber() && str_starts_with($routeName, 'subscriber.')) {
            return true;
        }

        // Allow access to common routes
        $commonRoutes = [
            'login',
            'logout',
            'password.request',
            'verification.notice',
        ];

        return in_array($routeName, $commonRoutes);
    }
}
