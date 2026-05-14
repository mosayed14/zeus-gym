<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RateLimiting
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decayMinutes = 1)
    {
        $key = $this->resolveRequestSignature($request);

        if ($this->tooManyAttempts($key, $maxAttempts, $decayMinutes)) {
            Log::warning('Rate limit exceeded', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'route' => $request->route() ? $request->route()->getName() : 'unknown',
                'attempts' => $this->getAttempts($key),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Too many attempts. Please try again later.',
                    'error' => 'rate_limit_exceeded',
                    'retry_after' => $this->availableIn($key) * 60,
                ], 429);
            }

            return response('Too Many Attempts', 429)
                ->header('Retry-After', $this->availableIn($key) * 60)
                ->header('X-RateLimit-Limit', $maxAttempts)
                ->header('X-RateLimit-Remaining', max(0, $maxAttempts - $this->getAttempts($key)))
                ->header('X-RateLimit-Reset', now()->addMinutes($decayMinutes)->getTimestamp());
        }

        $response = $next($request);

        // Add rate limit headers to response
        $response->headers->set('X-RateLimit-Limit', $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', max(0, $maxAttempts - $this->getAttempts($key)));
        $response->headers->set('X-RateLimit-Reset', now()->addMinutes($decayMinutes)->getTimestamp());

        return $response;
    }

    /**
     * Resolve rate limiting key.
     */
    protected function resolveRequestSignature(Request $request): string
    {
        $identifier = $request->ip();
        
        // If user is authenticated, include user ID in key
        if (auth()->check()) {
            $identifier .= '|' . auth()->id();
        }

        // Include route name for more granular limiting
        $route = $request->route() ? $request->route()->getName() : 'unknown';
        
        return sha1($identifier . '|' . $route);
    }

    /**
     * Determine if the key has too many attempts.
     */
    protected function tooManyAttempts(string $key, int $maxAttempts, int $decayMinutes): bool
    {
        return RateLimiter::tooManyAttempts($key, $maxAttempts, $decayMinutes);
    }

    /**
     * Get the number of attempts for the given key.
     */
    protected function getAttempts(string $key): int
    {
        return RateLimiter::attempts($key);
    }

    /**
     * Get the number of seconds until the key is again available.
     */
    protected function availableIn(string $key): int
    {
        return RateLimiter::availableIn($key);
    }

    /**
     * Clear the hits for the given key.
     */
    public static function clear(string $key): void
    {
        RateLimiter::clear($key);
    }

    /**
     * Increment the counter for a given key.
     */
    public static function increment(string $key, int $decayMinutes = 1): int
    {
        return RateLimiter::hit($key, $decayMinutes * 60);
    }

    /**
     * Get rate limit statistics.
     */
    public static function getStats(): array
    {
        // This would require a custom implementation to track all rate limits
        // For now, return basic Redis stats if available
        try {
            if (app()->bound('redis')) {
                $redis = app('redis');
                $keys = $redis->keys('rate_limit:*');
                
                return [
                    'total_keys' => count($keys),
                    'active_limits' => count(array_filter($keys, function($key) use ($redis) {
                        return $redis->ttl($key) > 0;
                    })),
                ];
            }
        } catch (\Exception $e) {
            Log::error('Failed to get rate limit stats: ' . $e->getMessage());
        }

        return [
            'total_keys' => 0,
            'active_limits' => 0,
        ];
    }

    /**
     * Clean up expired rate limit keys.
     */
    public static function cleanup(): int
    {
        try {
            if (app()->bound('redis')) {
                $redis = app('redis');
                $keys = $redis->keys('rate_limit:*');
                $cleaned = 0;

                foreach ($keys as $key) {
                    if ($redis->ttl($key) <= 0) {
                        $redis->del($key);
                        $cleaned++;
                    }
                }

                Log::info("Cleaned up {$cleaned} expired rate limit keys");
                return $cleaned;
            }
        } catch (\Exception $e) {
            Log::error('Failed to cleanup rate limits: ' . $e->getMessage());
        }

        return 0;
    }
}
