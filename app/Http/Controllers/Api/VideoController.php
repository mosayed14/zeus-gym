<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    /**
     * Get all videos
     */
    public function index(Request $request)
    {
        $query = Video::query();

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search by title
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by duration range
        if ($request->has('min_duration')) {
            $query->where('duration', '>=', $request->min_duration);
        }
        if ($request->has('max_duration')) {
            $query->where('duration', '<=', $request->max_duration);
        }

        $videos = $query->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $videos
        ]);
    }

    /**
     * Create new video (Admin only)
     */
    public function store(Request $request)
    {
        if (!$request->user()->can('manage-videos')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'required|string|max:500',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'nullable|string|max:100',
            'duration' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['title', 'description', 'video_url', 'category', 'duration']);
        $data['is_active'] = $request->boolean('is_active', true);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->storeAs('videos/thumbnails', $thumbnailName, 'public');
            $data['thumbnail'] = 'videos/thumbnails/' . $thumbnailName;
        }

        $video = Video::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Video created successfully',
            'data' => $video
        ], 201);
    }

    /**
     * Get specific video
     */
    public function show($id)
    {
        $video = Video::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $video
        ]);
    }

    /**
     * Update video (Admin only)
     */
    public function update(Request $request, $id)
    {
        if (!$request->user()->can('manage-videos')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $video = Video::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'required|string|max:500',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'nullable|string|max:100',
            'duration' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['title', 'description', 'video_url', 'category', 'duration']);
        $data['is_active'] = $request->boolean('is_active', $video->is_active);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($video->thumbnail) {
                Storage::disk('public')->delete($video->thumbnail);
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->storeAs('videos/thumbnails', $thumbnailName, 'public');
            $data['thumbnail'] = 'videos/thumbnails/' . $thumbnailName;
        }

        $video->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Video updated successfully',
            'data' => $video->fresh()
        ]);
    }

    /**
     * Delete video (Admin only)
     */
    public function destroy(Request $request, $id)
    {
        if (!$request->user()->can('manage-videos')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $video = Video::findOrFail($id);

        // Delete video thumbnail if exists
        if ($video->thumbnail) {
            Storage::disk('public')->delete($video->thumbnail);
        }

        $video->delete();

        return response()->json([
            'success' => true,
            'message' => 'Video deleted successfully'
        ]);
    }

    /**
     * Get video statistics (Admin only)
     */
    public function getStats(Request $request)
    {
        if (!$request->user()->can('manage-videos')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $stats = [
            'total_videos' => Video::count(),
            'active_videos' => Video::where('is_active', true)->count(),
            'categories' => Video::whereNotNull('category')
                ->pluck('category')
                ->unique()
                ->values(),
            'total_duration' => Video::sum('duration'),
            'average_duration' => Video::avg('duration'),
            'videos_by_category' => Video::whereNotNull('category')
                ->selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->orderBy('count', 'desc')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get videos by category
     */
    public function getByCategory($category)
    {
        $videos = Video::where('category', $category)
            ->where('is_active', true)
            ->orderBy('title')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $videos
        ]);
    }

    /**
     * Get all categories
     */
    public function getCategories()
    {
        $categories = Video::whereNotNull('category')
            ->where('is_active', true)
            ->pluck('category')
            ->unique()
            ->sort()
            ->values();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Toggle video status (Admin only)
     */
    public function toggleStatus(Request $request, $id)
    {
        if (!$request->user()->can('manage-videos')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $video = Video::findOrFail($id);
        $video->update(['is_active' => !$video->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Video status updated successfully',
            'data' => $video->fresh()
        ]);
    }

    /**
     * Get featured videos
     */
    public function getFeatured(Request $request)
    {
        $limit = $request->get('limit', 6);
        
        $videos = Video::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $videos
        ]);
    }
}
