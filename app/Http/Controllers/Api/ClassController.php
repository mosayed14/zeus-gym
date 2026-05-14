<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ClassModel;
use App\Models\Trainer;
use Carbon\Carbon;

class ClassController extends Controller
{
    /**
     * Get all classes (filtered and paginated)
     */
    public function index(Request $request)
    {
        $query = ClassModel::active()->with(['trainer']);

        // Filter by date
        if ($request->has('date')) {
            $date = Carbon::parse($request->date);
            $query->whereDate('schedule', $date->toDateString());
        }

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Filter by upcoming classes
        if ($request->get('upcoming', false)) {
            $query->where('schedule', '>', now());
        }

        // Filter by today's classes
        if ($request->get('today', false)) {
            $query->whereDate('schedule', now());
        }

        // Sort
        $sortBy = $request->get('sort_by', 'schedule');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $classes = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $classes
        ]);
    }

    /**
     * Get single class details
     */
    public function show(Request $request, $id)
    {
        $class = ClassModel::with(['trainer', 'bookings.user'])
            ->findOrFail($id);

        // Check if current user can book this class
        $canBook = false;
        if ($request->user()) {
            $canBook = $class->canBeBookedBy($request->user());
        }

        return response()->json([
            'success' => true,
            'data' => [
                'class' => $class,
                'can_book' => $canBook,
                'available_spots' => $class->getAvailableSpots(),
            ]
        ]);
    }

    /**
     * Create a new class (Admin only)
     */
    public function store(Request $request)
    {
        if (!$request->user()->can('create-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trainer_id' => 'nullable|exists:trainers,id',
            'max_capacity' => 'required|integer|min:1',
            'schedule' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15',
            'category' => 'nullable|string|max:100',
            'deducts_session' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $class = ClassModel::create([
            'name' => $request->name,
            'description' => $request->description,
            'trainer_id' => $request->trainer_id,
            'max_capacity' => $request->max_capacity,
            'current_bookings' => 0,
            'schedule' => $request->schedule,
            'duration_minutes' => $request->duration_minutes,
            'category' => $request->category,
            'is_active' => true,
            'deducts_session' => $request->get('deducts_session', false),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Class created successfully',
            'data' => $class->load('trainer')
        ], 201);
    }

    /**
     * Update class (Admin only)
     */
    public function update(Request $request, $id)
    {
        if (!$request->user()->can('edit-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $class = ClassModel::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'trainer_id' => 'sometimes|nullable|exists:trainers,id',
            'max_capacity' => 'sometimes|required|integer|min:1',
            'schedule' => 'sometimes|required|date|after:now',
            'duration_minutes' => 'sometimes|required|integer|min:15',
            'category' => 'sometimes|nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
            'deducts_session' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if reducing capacity below current bookings
        if ($request->has('max_capacity') && $request->max_capacity < $class->current_bookings) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot reduce capacity below current bookings',
                'current_bookings' => $class->current_bookings,
                'requested_capacity' => $request->max_capacity
            ], 422);
        }

        $class->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Class updated successfully',
            'data' => $class->load('trainer')
        ]);
    }

    /**
     * Delete class (Admin only)
     */
    public function destroy(Request $request, $id)
    {
        if (!$request->user()->can('delete-classes')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $class = ClassModel::findOrFail($id);

        // Check if class has bookings
        if ($class->current_bookings > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete class with active bookings',
                'current_bookings' => $class->current_bookings
            ], 400);
        }

        $class->delete();

        return response()->json([
            'success' => true,
            'message' => 'Class deleted successfully'
        ]);
    }

    /**
     * Get class categories
     */
    public function getCategories(Request $request)
    {
        $categories = ClassModel::active()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get today's classes
     */
    public function getTodayClasses(Request $request)
    {
        $classes = ClassModel::active()
            ->with(['trainer', 'bookings'])
            ->whereDate('schedule', now())
            ->orderBy('schedule', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $classes
        ]);
    }

    /**
     * Get upcoming classes
     */
    public function getUpcomingClasses(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $classes = ClassModel::active()
            ->with(['trainer'])
            ->where('schedule', '>', now())
            ->orderBy('schedule', 'asc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $classes
        ]);
    }

    /**
     * Get class statistics (Admin only)
     */
    public function getClassStats(Request $request)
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

        $classes = ClassModel::whereBetween('schedule', [$startDate, $endDate])->get();
        
        $stats = [
            'period' => $period,
            'total_classes' => $classes->count(),
            'upcoming_classes' => $classes->where('schedule', '>', now())->count(),
            'completed_classes' => $classes->where('schedule', '<=', now())->count(),
            'total_capacity' => $classes->sum('max_capacity'),
            'total_bookings' => $classes->sum('current_bookings'),
            'occupancy_rate' => $classes->sum('max_capacity') > 0 
                ? ($classes->sum('current_bookings') / $classes->sum('max_capacity')) * 100 
                : 0,
        ];

        // Category breakdown
        $categoryBreakdown = $classes->whereNotNull('category')
            ->groupBy('category')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'total_bookings' => $group->sum('current_bookings'),
                    'total_capacity' => $group->sum('max_capacity'),
                ];
            });

        $stats['category_breakdown'] = $categoryBreakdown;

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get classes by trainer
     */
    public function getClassesByTrainer(Request $request, $trainerId)
    {
        $trainer = Trainer::findOrFail($trainerId);
        
        $classes = ClassModel::active()
            ->where('trainer_id', $trainerId)
            ->with(['trainer'])
            ->where('schedule', '>', now())
            ->orderBy('schedule', 'asc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => [
                'trainer' => $trainer,
                'classes' => $classes,
            ]
        ]);
    }
}
