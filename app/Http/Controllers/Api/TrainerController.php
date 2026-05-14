<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Trainer;
use Illuminate\Support\Facades\Storage;

class TrainerController extends Controller
{
    /**
     * Get all trainers
     */
    public function index(Request $request)
    {
        $query = Trainer::query();

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Filter by specialization
        if ($request->has('specialization')) {
            $query->where('specialization', 'like', '%' . $request->specialization . '%');
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $trainers = $query->orderBy('name')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $trainers
        ]);
    }

    /**
     * Create new trainer (Admin only)
     */
    public function store(Request $request)
    {
        if (!$request->user()->can('manage-trainers')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'nullable|email|max:255|unique:trainers',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'bio', 'email', 'phone', 'specialization']);
        $data['is_active'] = $request->boolean('is_active', true);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('trainers', $imageName, 'public');
            $data['image'] = 'trainers/' . $imageName;
        }

        $trainer = Trainer::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Trainer created successfully',
            'data' => $trainer
        ], 201);
    }

    /**
     * Get specific trainer
     */
    public function show($id)
    {
        $trainer = Trainer::withCount(['classes' => function ($query) {
            $query->where('schedule', '>=', now());
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $trainer
        ]);
    }

    /**
     * Update trainer (Admin only)
     */
    public function update(Request $request, $id)
    {
        if (!$request->user()->can('manage-trainers')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $trainer = Trainer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'nullable|email|max:255|unique:trainers,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'bio', 'email', 'phone', 'specialization']);
        $data['is_active'] = $request->boolean('is_active', $trainer->is_active);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($trainer->image) {
                Storage::disk('public')->delete($trainer->image);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('trainers', $imageName, 'public');
            $data['image'] = 'trainers/' . $imageName;
        }

        $trainer->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Trainer updated successfully',
            'data' => $trainer->fresh()
        ]);
    }

    /**
     * Delete trainer (Admin only)
     */
    public function destroy(Request $request, $id)
    {
        if (!$request->user()->can('manage-trainers')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $trainer = Trainer::findOrFail($id);

        // Check if trainer has upcoming classes
        if ($trainer->classes()->where('schedule', '>=', now())->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete trainer with upcoming classes'
            ], 400);
        }

        // Delete trainer image if exists
        if ($trainer->image) {
            Storage::disk('public')->delete($trainer->image);
        }

        $trainer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Trainer deleted successfully'
        ]);
    }

    /**
     * Get trainer statistics (Admin only)
     */
    public function getStats(Request $request)
    {
        if (!$request->user()->can('manage-trainers')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $stats = [
            'total_trainers' => Trainer::count(),
            'active_trainers' => Trainer::where('is_active', true)->count(),
            'specializations' => Trainer::whereNotNull('specialization')
                ->pluck('specialization')
                ->unique()
                ->values(),
            'trainers_with_classes' => Trainer::whereHas('classes')->count(),
            'top_trainers' => Trainer::withCount('classes')
                ->orderBy('classes_count', 'desc')
                ->limit(5)
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get trainers by specialization
     */
    public function getBySpecialization($specialization)
    {
        $trainers = Trainer::where('specialization', $specialization)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $trainers
        ]);
    }

    /**
     * Toggle trainer status (Admin only)
     */
    public function toggleStatus(Request $request, $id)
    {
        if (!$request->user()->can('manage-trainers')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $trainer = Trainer::findOrFail($id);
        $trainer->update(['is_active' => !$trainer->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Trainer status updated successfully',
            'data' => $trainer->fresh()
        ]);
    }
}
