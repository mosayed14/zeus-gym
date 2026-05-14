<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleRestriction
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Check if user has the required role
        switch ($role) {
            case 'admin':
                if (!$user->hasRole(['Admin', 'Super Admin'])) {
                    abort(403, 'Unauthorized access. Admin role required.');
                }
                break;
                
            case 'staff':
                if (!$user->hasRole('Staff')) {
                    abort(403, 'Unauthorized access. Staff role required.');
                }
                break;
                
            case 'subscriber':
                if (!$user->hasRole('Member')) {
                    abort(403, 'Unauthorized access. Subscriber role required.');
                }
                break;
                
            case 'admin_or_staff':
                if (!$user->hasRole(['Admin', 'Super Admin', 'Staff'])) {
                    abort(403, 'Unauthorized access. Admin or Staff role required.');
                }
                break;
        }
        
        return $next($request);
    }
}
