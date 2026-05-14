<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class XssProtection
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Apply XSS protection to all input data
        $this->sanitizeInput($request);

        return $next($request);
    }

    /**
     * Sanitize input data to prevent XSS attacks.
     */
    private function sanitizeInput(Request $request): void
    {
        $allInput = $request->all();

        foreach ($allInput as $key => $value) {
            if (is_array($value)) {
                $sanitizedValue = $this->sanitizeArray($value);
            } elseif (is_string($value)) {
                $sanitizedValue = $this->sanitizeString($value);
            } else {
                $sanitizedValue = $value;
            }

            // Replace the input value
            $request->merge([$key => $sanitizedValue]);
        }
    }

    /**
     * Sanitize array values.
     */
    private function sanitizeArray(array $array): array
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->sanitizeArray($value);
            } elseif (is_string($value)) {
                $array[$key] = $this->sanitizeString($value);
            }
        }

        return $array;
    }

    /**
     * Sanitize string to prevent XSS.
     */
    private function sanitizeString(string $string): string
    {
        // Remove potentially dangerous characters
        $string = htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Remove JavaScript event handlers
        $string = preg_replace('/on\w+\s*=\s*["\']?[^"\']*["\']?/i', '', $string);
        
        // Remove script tags
        $string = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*<\/script>)/i', '', $string);
        
        // Remove iframe tags
        $string = preg_replace('/<iframe\b[^<]*(?:(?!<\/iframe>)<[^<]*<\/iframe>)/i', '', $string);
        
        // Remove object tags
        $string = preg_replace('/<object\b[^<]*(?:(?!<\/object>)<[^<]*<\/object>)/i', '', $string);
        
        // Remove embed tags
        $string = preg_replace('/<embed\b[^<]*(?:(?!<\/embed>)<[^<]*<\/embed>)/i', '', $string);
        
        // Remove dangerous CSS expressions
        $string = preg_replace('/expression\s*\(/i', '', $string);
        
        // Remove data: URLs
        $string = preg_replace('/data\s*:\s*["\']?[^"\']*["\']?/i', '', $string);
        
        // Remove vbscript: URLs
        $string = preg_replace('/vbscript\s*:/i', '', $string);
        
        // Remove javascript: URLs
        $string = preg_replace('/javascript\s*:/i', '', $string);
        
        // Remove HTML comments that might contain scripts
        $string = preg_replace('/<!--.*?-->/s', '', $string);
        
        // Strip remaining HTML tags for security
        $string = strip_tags($string);
        
        // Normalize whitespace
        $string = trim($string);
        
        return $string;
    }

    /**
     * Validate and sanitize JSON input.
     */
    public static function sanitizeJson(string $json): string
    {
        // Remove potentially dangerous characters from JSON
        $json = htmlspecialchars($json, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Validate JSON structure
        json_decode($json);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('Invalid JSON input detected', [
                'error' => json_last_error_msg(),
                'input' => substr($json, 0, 200), // Log first 200 chars
            ]);
            return '{}'; // Return empty object for invalid JSON
        }
        
        return $json;
    }

    /**
     * Check for potential XSS in string.
     */
    public static function containsXss(string $string): bool
    {
        $xssPatterns = [
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*<\/script>)/i',
            '/<iframe\b[^<]*(?:(?!<\/iframe>)<[^<]*<\/iframe>)/i',
            '/<object\b[^<]*(?:(?!<\/object>)<[^<]*<\/object>)/i',
            '/<embed\b[^<]*(?:(?!<\/embed>)<[^<]*<\/embed>)/i',
            '/javascript\s*:/i',
            '/vbscript\s*:/i',
            '/on\w+\s*=/i',
            '/expression\s*\(/i',
            '/data\s*:\s*["\']?[^"\']*["\']?/i',
        ];

        foreach ($xssPatterns as $pattern) {
            if (preg_match($pattern, $string)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Log XSS attempt for monitoring.
     */
    private function logXssAttempt(Request $request, string $input, string $pattern): void
    {
        Log::warning('Potential XSS attempt detected and blocked', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'route' => $request->route() ? $request->route()->getName() : 'unknown',
            'input_key' => $input,
            'pattern_matched' => $pattern,
            'input_value' => substr($request->input($input), 0, 200),
        ]);
    }
}
