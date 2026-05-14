<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Upload file to storage and return path.
     */
    public function uploadFile(UploadedFile $file, string $directory = 'uploads'): array
    {
        try {
            // Validate file
            if (!$file->isValid()) {
                return [
                    'success' => false,
                    'message' => 'File is not valid',
                    'path' => null,
                ];
            }

            // Generate unique filename
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            
            // Store file
            $path = $file->storeAs($directory, $filename, 'public');
            
            return [
                'success' => true,
                'message' => 'File uploaded successfully',
                'path' => $path,
                'url' => Storage::url($path),
                'filename' => $filename,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'File upload failed: ' . $e->getMessage(),
                'path' => null,
            ];
        }
    }

    /**
     * Upload payment proof image.
     */
    public function uploadPaymentProof(UploadedFile $file): array
    {
        return $this->uploadFile($file, 'payment-proofs');
    }

    /**
     * Upload profile image.
     */
    public function uploadProfileImage(UploadedFile $file): array
    {
        return $this->uploadFile($file, 'profiles');
    }

    /**
     * Upload document.
     */
    public function uploadDocument(UploadedFile $file): array
    {
        return $this->uploadFile($file, 'documents');
    }

    /**
     * Delete file from storage.
     */
    public function deleteFile(string $path): bool
    {
        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                return true;
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get file URL.
     */
    public function getFileUrl(string $path): string
    {
        return Storage::url($path);
    }

    /**
     * Validate file type and size.
     */
    public function validateFile(UploadedFile $file, array $allowedTypes = [], int $maxSize = 5120): array
    {
        $errors = [];
        
        // Check file size (in KB)
        if ($file->getSize() > $maxSize * 1024) {
            $errors[] = 'File size must be less than ' . $maxSize . 'KB';
        }
        
        // Check file type
        if (!empty($allowedTypes) && !in_array($file->getMimeType(), $allowedTypes)) {
            $errors[] = 'File type not allowed';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Get file information.
     */
    public function getFileInfo(string $path): array
    {
        try {
            if (Storage::disk('public')->exists($path)) {
                $fullPath = Storage::disk('public')->path($path);
                return [
                    'exists' => true,
                    'path' => $path,
                    'url' => Storage::url($path),
                    'size' => filesize($fullPath),
                    'modified' => filemtime($fullPath),
                ];
            }
            return [
                'exists' => false,
                'path' => null,
                'url' => null,
            ];
        } catch (\Exception $e) {
            return [
                'exists' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
