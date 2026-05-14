<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Admin;
use App\Models\Staff;
use App\Models\Subscriber;

class RoleBasedAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user has the required role
        if (!$this->hasRole($user, $role)) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }

    /**
     * Check if user has the specified role.
     */
    private function hasRole(User $user, string $role): bool
    {
        switch ($role) {
            case 'admin':
                return $user->isAdmin();
            case 'staff':
                return $user->isStaff();
            case 'subscriber':
                return $user->isSubscriber();
            default:
                return false;
        }
    }
}
