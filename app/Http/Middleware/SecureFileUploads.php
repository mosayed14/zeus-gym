<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecureFileUploads
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if request contains file uploads
        if ($request->hasFile()) {
            $files = $request->allFiles();
            
            foreach ($files as $key => $file) {
                if ($this->isInvalidFile($file, $key)) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Invalid file: ' . $this->getErrorMessage($file, $key),
                            'error' => 'file_validation_failed'
                        ], 422);
                    }

                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file upload',
                        'errors' => [
                            $key => [$this->getErrorMessage($file, $key)]
                        ]
                    ], 422);
                }
            }
        }

        return $next($request);
    }

    /**
     * Check if uploaded file is valid.
     */
    private function isInvalidFile($file, string $key): bool
    {
        // Check if file was actually uploaded
        if (!$file || !$file->isValid()) {
            return true;
        }

        // Check file size (max 10MB)
        $maxSize = 10 * 1024 * 1024; // 10MB in bytes
        if ($file->getSize() > $maxSize) {
            return true;
        }

        // Check file extension
        $allowedExtensions = $this->getAllowedExtensions($key);
        $extension = strtolower($file->getClientOriginalExtension());
        
        if (!in_array($extension, $allowedExtensions)) {
            return true;
        }

        // Check MIME type
        $allowedMimeTypes = $this->getAllowedMimeTypes($key);
        $mimeType = $file->getMimeType();
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            return true;
        }

        // Check for malicious content in image files
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
            if ($this->containsMaliciousContent($file)) {
                Log::warning('Potential malicious file upload detected', [
                    'file' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                    'ip' => request()->ip(),
                ]);
                return true;
            }
        }

        return false;
    }

    /**
     * Get allowed file extensions based on field name.
     */
    private function getAllowedExtensions(string $key): array
    {
        $extensions = [
            'profile_image' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'payment_proof' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'],
            'logo' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
            'document' => ['pdf', 'doc', 'docx', 'txt'],
            'import' => ['csv', 'xlsx', 'xls'],
        ];

        return $extensions[$key] ?? ['jpg', 'jpeg', 'png', 'gif'];
    }

    /**
     * Get allowed MIME types based on field name.
     */
    private function getAllowedMimeTypes(string $key): array
    {
        $mimeTypes = [
            'profile_image' => [
                'image/jpeg', 'image/png', 'image/gif', 'image/webp'
            ],
            'payment_proof' => [
                'image/jpeg', 'image/png', 'application/pdf', 
                'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ],
            'logo' => [
                'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'
            ],
            'document' => [
                'application/pdf', 'application/msword', 
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'text/plain'
            ],
            'import' => [
                'text/csv', 'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ],
        ];

        return $mimeTypes[$key] ?? ['image/jpeg', 'image/png', 'image/gif'];
    }

    /**
     * Check for malicious content in image files.
     */
    private function containsMaliciousContent($file): bool
    {
        // Get file content
        $content = file_get_contents($file->getRealPath());
        
        // Check for PHP tags
        if (strpos($content, '<?php') !== false || strpos($content, '<?') !== false) {
            return true;
        }

        // Check for JavaScript
        if (strpos($content, '<script') !== false || strpos($content, 'javascript:') !== false) {
            return true;
        }

        // Check for suspicious patterns
        $suspiciousPatterns = [
            '/eval\s*\(/i',
            '/base64_decode\s*\(/i',
            '/system\s*\(/i',
            '/exec\s*\(/i',
            '/shell_exec\s*\(/i',
            '/passthru\s*\(/i',
        ];

        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get error message for invalid file.
     */
    private function getErrorMessage($file, string $key): string
    {
        if (!$file || !$file->isValid()) {
            return 'File upload failed';
        }

        $maxSize = 10 * 1024 * 1024; // 10MB
        if ($file->getSize() > $maxSize) {
            return 'File size exceeds maximum limit of 10MB';
        }

        $allowedExtensions = $this->getAllowedExtensions($key);
        $extension = strtolower($file->getClientOriginalExtension());
        
        if (!in_array($extension, $allowedExtensions)) {
            $allowedList = implode(', ', $allowedExtensions);
            return "File type not allowed. Allowed types: {$allowedList}";
        }

        $allowedMimeTypes = $this->getAllowedMimeTypes($key);
        $mimeType = $file->getMimeType();
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            return 'File MIME type not allowed';
        }

        if ($this->containsMaliciousContent($file)) {
            return 'File contains potentially malicious content';
        }

        return 'File validation failed';
    }

    /**
     * Generate secure filename.
     */
    public static function generateSecureFilename(string $originalName, string $extension): string
    {
        // Remove special characters and spaces
        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $originalName);
        
        // Generate random string
        $random = Str::random(10);
        
        return $random . '_' . $filename . '.' . $extension;
    }

    /**
     * Validate file path to prevent directory traversal.
     */
    public static function validateFilePath(string $path): bool
    {
        // Check for directory traversal attempts
        if (strpos($path, '..') !== false || strpos($path, './') !== false) {
            return false;
        }

        // Check for absolute paths
        if (strpos($path, '/') === 0 || strpos($path, '\\') === 0) {
            return false;
        }

        return true;
    }
}
