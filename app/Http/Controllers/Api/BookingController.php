<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Booking;
use App\Models\ClassModel;
use App\Models\UserSubscription;

class BookingController extends Controller
{
    /**
     * Get user bookings (or all bookings for admin)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // If user is not admin/staff, only show their own bookings
        if (!$user->can('view-classes')) {
            $bookings = Booking::where('user_id', $user->id)
                ->with(['user', 'classModel.trainer'])
                ->orderBy('booking_time', 'desc')
                ->paginate(20);
        } else {
            // Admin/Staff can view all bookings
            $bookings = Booking::with(['user', 'classModel.trainer'])
                ->orderBy('booking_time', 'desc')
                ->paginate(20);
        }

        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }

    /**
     * Create a new booking
     */
    public function store(Request $request)
    {
        if (!$request->user()->can('book-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'class_id' => 'required|exists:classes,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $class = ClassModel::findOrFail($request->class_id);

        // Check if user can book this class
        if (!$class->canBeBookedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot book this class',
                'reason' => $class->isFull() ? 'Class is full' : 'Already booked or class inactive'
            ], 400);
        }

        // Check if user has active subscription (if required)
        if ($class->deducts_session && !$user->hasActiveSubscription()) {
            return response()->json([
                'success' => false,
                'message' => 'Active subscription required for this class'
            ], 403);
        }

        // Check if user has remaining sessions (if class deducts sessions)
        if ($class->deducts_session && !$user->canAttend()) {
            return response()->json([
                'success' => false,
                'message' => 'No remaining sessions available'
            ], 403);
        }

        // Check for time conflicts (user cannot book overlapping classes)
        $conflictingBooking = Booking::where('user_id', $user->id)
            ->where('status', 'booked')
            ->whereHas('classModel', function ($query) use ($class) {
                $query->where(function ($q) use ($class) {
                    $q->whereBetween('schedule', [
                        $class->schedule,
                        $class->schedule->copy()->addMinutes($class->duration_minutes)
                    ])
                    ->orWhere(function ($q) use ($class) {
                        $classEndTime = $class->schedule->copy()->addMinutes($class->duration_minutes);
                        $q->where('schedule', '<=', $class->schedule)
                          ->whereRaw('(schedule + INTERVAL duration_minutes MINUTE) > ?', [$class->schedule]);
                    });
                });
            })
            ->first();

        if ($conflictingBooking) {
            return response()->json([
                'success' => false,
                'message' => 'Time conflict with existing booking',
                'conflicting_class' => $conflictingBooking->classModel
            ], 400);
        }

        // Create booking
        $booking = Booking::create([
            'user_id' => $user->id,
            'class_id' => $class->id,
            'booking_time' => now(),
            'status' => 'booked',
        ]);

        // Update class current bookings
        $class->increment('current_bookings');

        return response()->json([
            'success' => true,
            'message' => 'Class booked successfully',
            'data' => $booking->load(['user', 'classModel.trainer'])
        ], 201);
    }

    /**
     * Update booking (cancel or change status)
     */
    public function update(Request $request, $id)
    {
        $booking = Booking::with(['user', 'classModel'])->findOrFail($id);

        // Check permission
        if ($booking->user_id != $request->user()->id && !$request->user()->can('view-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:cancelled,attended,no_show',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $oldStatus = $booking->status;
        $newStatus = $request->status;

        // Handle status changes
        if ($oldStatus === 'booked' && $newStatus === 'cancelled') {
            // Check if class is in the future (can only cancel upcoming classes)
            if ($booking->classModel->schedule <= now()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot cancel past or ongoing classes'
                ], 400);
            }

            $booking->cancel();
            
            // Refund session if class deducts sessions
            if ($booking->classModel->deducts_session) {
                $activeSubscription = $booking->user->activeSubscription()->first();
                if ($activeSubscription && $activeSubscription->remaining_sessions !== null) {
                    $activeSubscription->increment('remaining_sessions');
                }
            }

        } elseif ($oldStatus === 'booked' && in_array($newStatus, ['attended', 'no_show'])) {
            // Only admin/staff can mark as attended/no_show
            if (!$request->user()->can('view-classes')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            $booking->status = $newStatus;
            $booking->notes = $request->notes;
            $booking->save();

            // Deduct session if marking as attended and class deducts sessions
            if ($newStatus === 'attended' && $booking->classModel->deducts_session) {
                $activeSubscription = $booking->user->activeSubscription()->first();
                if ($activeSubscription && $activeSubscription->remaining_sessions !== null) {
                    $activeSubscription->deductSession();
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking updated successfully',
            'data' => $booking->fresh()->load(['user', 'classModel.trainer'])
        ]);
    }

    /**
     * Delete booking (force cancel)
     */
    public function destroy(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        // Check permission
        if ($booking->user_id != $request->user()->id && !$request->user()->can('view-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Only allow deletion of future bookings
        if ($booking->classModel->schedule <= now()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete past or ongoing bookings'
            ], 400);
        }

        // Cancel the booking (which handles class capacity)
        $booking->cancel();

        return response()->json([
            'success' => true,
            'message' => 'Booking deleted successfully'
        ]);
    }

    /**
     * Get booking details
     */
    public function show(Request $request, $id)
    {
        $booking = Booking::with(['user', 'classModel.trainer'])
            ->findOrFail($id);

        // Check permission
        if ($booking->user_id != $request->user()->id && !$request->user()->can('view-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $booking
        ]);
    }

    /**
     * Get today's bookings (Admin only)
     */
    public function getTodayBookings(Request $request)
    {
        if (!$request->user()->can('view-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $bookings = Booking::with(['user', 'classModel.trainer'])
            ->whereHas('classModel', function ($query) {
                $query->whereDate('schedule', now());
            })
            ->orderBy('booking_time', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }

    /**
     * Get booking statistics (Admin only)
     */
    public function getBookingStats(Request $request)
    {
        if (!$request->user()->can('view-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $period = $request->get('period', 'month'); // week, month, year

        switch ($period) {
            case 'week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
            default:
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
        }

        $bookings = Booking::whereBetween('booking_time', [$startDate, $endDate])->get();
        
        $stats = [
            'period' => $period,
            'total_bookings' => $bookings->count(),
            'booked' => $bookings->where('status', 'booked')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
            'attended' => $bookings->where('status', 'attended')->count(),
            'no_show' => $bookings->where('status', 'no_show')->count(),
            'attendance_rate' => $bookings->whereIn('status', ['attended', 'no_show'])->count() > 0
                ? ($bookings->where('status', 'attended')->count() / $bookings->whereIn('status', ['attended', 'no_show'])->count()) * 100
                : 0,
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Check in user for class (Admin/Staff only)
     */
    public function checkIn(Request $request, $id)
    {
        if (!$request->user()->can('scan-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $booking = Booking::with(['user', 'classModel'])->findOrFail($id);

        if ($booking->status !== 'booked') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is not active'
            ], 400);
        }

        // Check if class is happening today
        if ($booking->classModel->schedule->toDateString() !== now()->toDateString()) {
            return response()->json([
                'success' => false,
                'message' => 'Can only check in for today\'s classes'
            ], 400);
        }

        // Check if class time is within reasonable range (e.g., 30 minutes before to 30 minutes after start)
        $classStart = $booking->classModel->schedule;
        $now = now();
        $timeDiff = abs($now->diffInMinutes($classStart));
        
        if ($timeDiff > 30) {
            return response()->json([
                'success' => false,
                'message' => 'Check-in only allowed within 30 minutes of class start time'
            ], 400);
        }

        $booking->markAsAttended();

        return response()->json([
            'success' => true,
            'message' => 'Check-in successful',
            'data' => $booking->fresh()
        ]);
    }
}
