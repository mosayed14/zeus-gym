<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ValidateCsrfToken
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip CSRF validation for API routes with Sanctum
        if ($request->is('api/*') && $request->bearerToken()) {
            return $next($request);
        }

        // Validate CSRF token for web routes
        if ($request->isMethod('POST') && !$this->isExemptRoute($request)) {
            $token = $request->header('X-CSRF-TOKEN') ?: $request->input('_token');
            
            if (!$token || $token !== csrf_token()) {
                Log::warning('CSRF token validation failed', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'route' => $request->route() ? $request->route()->getName() : 'unknown',
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid CSRF token',
                        'error' => 'csrf_token_invalid'
                    ], 419);
                }

                abort(419, 'Page Expired - CSRF Token Mismatch');
            }
        }

        return $next($request);
    }

    /**
     * Check if route is exempt from CSRF validation.
     */
    private function isExemptRoute(Request $request): bool
    {
        $exemptRoutes = [
            'login',
            'register',
            'logout',
            'password.request',
            'password.email',
            'password.update',
        ];

        return in_array($request->route() ? $request->route()->getName() : null, $exemptRoutes);
    }
}
