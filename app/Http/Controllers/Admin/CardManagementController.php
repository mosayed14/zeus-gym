<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Staff;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CardManagementController extends Controller
{
    private FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Display card/ID management page.
     */
    public function index(): View
    {
        // Get all users with their card/fingerprint IDs
        $subscribers = Subscriber::with('user')
            ->whereNotNull('user_id')
            ->get()
            ->map(function ($subscriber) {
                return [
                    'id' => $subscriber->id,
                    'name' => $subscriber->name,
                    'email' => $subscriber->email,
                    'phone' => $subscriber->phone,
                    'card_id' => $subscriber->card_id,
                    'fingerprint_id' => $subscriber->fingerprint_id,
                    'face_id' => $subscriber->face_id,
                    'type' => 'subscriber',
                    'status' => $subscriber->status,
                ];
            });

        $staff = Staff::with('user')
            ->whereNotNull('user_id')
            ->get()
            ->map(function ($staffMember) {
                return [
                    'id' => $staffMember->id,
                    'name' => $staffMember->name,
                    'email' => $staffMember->user->email ?? null,
                    'phone' => $staffMember->phone,
                    'card_id' => $staffMember->card_id,
                    'fingerprint_id' => $staffMember->fingerprint_id,
                    'face_id' => $staffMember->face_id,
                    'employee_id' => $staffMember->employee_id,
                    'type' => 'staff',
                    'employment_status' => $staffMember->employment_status,
                ];
            });

        // Combine all users
        $allUsers = $subscribers->concat($staff);

        return view('admin.card-management', compact('allUsers'));
    }

    /**
     * Update card ID for user.
     */
    public function updateCardId(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'card_id' => 'required|string|max:50|unique:subscribers,card_id,' . $user->id . '|unique:staff,card_id,' . $user->id,
        ]);

        try {
            // Get user profile based on type
            if ($user->userable_type === 'App\Models\Subscriber') {
                $subscriber = Subscriber::where('user_id', $user->id)->first();
                if ($subscriber) {
                    $subscriber->update(['card_id' => $validated['card_id']]);
                }
            } elseif ($user->userable_type === 'App\Models\Staff') {
                $staff = Staff::where('user_id', $user->id)->first();
                if ($staff) {
                    $staff->update(['card_id' => $validated['card_id']]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Card ID updated successfully',
                'card_id' => $validated['card_id'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update card ID: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update fingerprint ID for user.
     */
    public function updateFingerprintId(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'fingerprint_id' => 'required|string|max:50|unique:subscribers,fingerprint_id,' . $user->id . '|unique:staff,fingerprint_id,' . $user->id,
        ]);

        try {
            // Get user profile based on type
            if ($user->userable_type === 'App\Models\Subscriber') {
                $subscriber = Subscriber::where('user_id', $user->id)->first();
                if ($subscriber) {
                    $subscriber->update(['fingerprint_id' => $validated['fingerprint_id']]);
                }
            } elseif ($user->userable_type === 'App\Models\Staff') {
                $staff = Staff::where('user_id', $user->id)->first();
                if ($staff) {
                    $staff->update(['fingerprint_id' => $validated['fingerprint_id']]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Fingerprint ID updated successfully',
                'fingerprint_id' => $validated['fingerprint_id'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update fingerprint ID: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update face ID for user.
     */
    public function updateFaceId(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'face_id' => 'required|string|max:50|unique:subscribers,face_id,' . $user->id . '|unique:staff,face_id,' . $user->id,
        ]);

        try {
            // Get user profile based on type
            if ($user->userable_type === 'App\Models\Subscriber') {
                $subscriber = Subscriber::where('user_id', $user->id)->first();
                if ($subscriber) {
                    $subscriber->update(['face_id' => $validated['face_id']]);
                }
            } elseif ($user->userable_type === 'App\Models\Staff') {
                $staff = Staff::where('user_id', $user->id)->first();
                if ($staff) {
                    $staff->update(['face_id' => $validated['face_id']]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Face ID updated successfully',
                'face_id' => $validated['face_id'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update face ID: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove card ID from user.
     */
    public function removeCardId(User $user): JsonResponse
    {
        try {
            // Get user profile based on type
            if ($user->userable_type === 'App\Models\Subscriber') {
                $subscriber = Subscriber::where('user_id', $user->id)->first();
                if ($subscriber) {
                    $subscriber->update(['card_id' => null]);
                }
            } elseif ($user->userable_type === 'App\Models\Staff') {
                $staff = Staff::where('user_id', $user->id)->first();
                if ($staff) {
                    $staff->update(['card_id' => null]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Card ID removed successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove card ID: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove fingerprint ID from user.
     */
    public function removeFingerprintId(User $user): JsonResponse
    {
        try {
            // Get user profile based on type
            if ($user->userable_type === 'App\Models\Subscriber') {
                $subscriber = Subscriber::where('user_id', $user->id)->first();
                if ($subscriber) {
                    $subscriber->update(['fingerprint_id' => null]);
                }
            } elseif ($user->userable_type === 'App\Models\Staff') {
                $staff = Staff::where('user_id', $user->id)->first();
                if ($staff) {
                    $staff->update(['fingerprint_id' => null]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Fingerprint ID removed successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove fingerprint ID: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search users by card/fingerprint ID.
     */
    public function searchByCardId(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search_term' => 'required|string|max:50',
        ]);

        try {
            $searchTerm = $validated['search_term'];
            
            // Search in subscribers
            $subscriber = Subscriber::with('user')
                ->where(function ($query) use ($searchTerm) {
                    $query->where('card_id', $searchTerm)
                          ->orWhere('fingerprint_id', $searchTerm)
                          ->orWhere('face_id', $searchTerm);
                })
                ->first();

            if ($subscriber) {
                return response()->json([
                    'success' => true,
                    'user' => [
                        'id' => $subscriber->id,
                        'name' => $subscriber->name,
                        'email' => $subscriber->email,
                        'phone' => $subscriber->phone,
                        'card_id' => $subscriber->card_id,
                        'fingerprint_id' => $subscriber->fingerprint_id,
                        'face_id' => $subscriber->face_id,
                        'type' => 'subscriber',
                        'status' => $subscriber->status,
                    ]
                ]);
            }

            // Search in staff
            $staff = Staff::with('user')
                ->where(function ($query) use ($searchTerm) {
                    $query->where('card_id', $searchTerm)
                          ->orWhere('fingerprint_id', $searchTerm)
                          ->orWhere('face_id', $searchTerm);
                })
                ->first();

            if ($staff) {
                return response()->json([
                    'success' => true,
                    'user' => [
                        'id' => $staff->id,
                        'name' => $staff->name,
                        'email' => $staff->user->email ?? null,
                        'phone' => $staff->phone,
                        'card_id' => $staff->card_id,
                        'fingerprint_id' => $staff->fingerprint_id,
                        'face_id' => $staff->face_id,
                        'employee_id' => $staff->employee_id,
                        'type' => 'staff',
                        'employment_status' => $staff->employment_status,
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No user found with this card/fingerprint ID',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Search failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate QR code for user.
     */
    public function generateQrCode(User $user): JsonResponse
    {
        try {
            // Generate QR code data
            $qrData = [
                'user_id' => $user->id,
                'email' => $user->email,
                'type' => $user->userable_type,
                'generated_at' => now()->toISOString(),
            ];

            return response()->json([
                'success' => true,
                'qr_data' => $qrData,
                'message' => 'QR code generated successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate QR code: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get card management statistics.
     */
    public function getStats(): JsonResponse
    {
        try {
            $stats = [
                'total_users' => User::count(),
                'subscribers_with_cards' => Subscriber::whereNotNull('card_id')->count(),
                'subscribers_with_fingerprints' => Subscriber::whereNotNull('fingerprint_id')->count(),
                'staff_with_cards' => Staff::whereNotNull('card_id')->count(),
                'staff_with_fingerprints' => Staff::whereNotNull('fingerprint_id')->count(),
                'unassigned_cards' => $this->getUnassignedCardIds(),
                'recent_assignments' => $this->getRecentAssignments(),
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get stats: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get unassigned card IDs.
     */
    private function getUnassignedCardIds(): array
    {
        // This would typically come from a card management system
        // For now, return empty array
        return [];
    }

    /**
     * Get recent card assignments.
     */
    private function getRecentAssignments(): array
    {
        $recentAssignments = [];
        
        // Get recent subscriber card assignments
        $subscriberUpdates = Subscriber::with('user')
            ->whereNotNull('card_id')
            ->orWhereNotNull('fingerprint_id')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        foreach ($subscriberUpdates as $subscriber) {
            $recentAssignments[] = [
                'user_name' => $subscriber->name,
                'user_type' => 'subscriber',
                'card_id' => $subscriber->card_id,
                'fingerprint_id' => $subscriber->fingerprint_id,
                'updated_at' => $subscriber->updated_at->format('Y-m-d H:i'),
            ];
        }

        // Get recent staff card assignments
        $staffUpdates = Staff::with('user')
            ->whereNotNull('card_id')
            ->orWhereNotNull('fingerprint_id')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        foreach ($staffUpdates as $staff) {
            $recentAssignments[] = [
                'user_name' => $staff->name,
                'user_type' => 'staff',
                'card_id' => $staff->card_id,
                'fingerprint_id' => $staff->fingerprint_id,
                'updated_at' => $staff->updated_at->format('Y-m-d H:i'),
            ];
        }

        return $recentAssignments;
    }
}
