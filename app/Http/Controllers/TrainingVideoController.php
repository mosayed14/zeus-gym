<?php

namespace App\Http\Controllers;

use App\Models\TrainingVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TrainingVideoController extends Controller
{
    /**
     * Display training videos page
     */
    public function index(Request $request)
    {
        $query = TrainingVideo::active()->with('uploader');

        // Apply filters
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('difficulty')) {
            $query->byDifficulty($request->difficulty);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('instructor_name', 'like', "%{$search}%");
            });
        }

        $videos = $query->orderBy('created_at', 'desc')->paginate(12);

        // Get categories for filter
        $categories = TrainingVideo::active()->distinct()->pluck('category');
        
        // Get user role for management access
        $user = Auth::user();
        $canManage = $user ? $user->hasRole(['Admin', 'Super Admin']) : false;

        return view('training-videos.index', compact('videos', 'categories', 'canManage'));
    }

    /**
     * Show video details
     */
    public function show($id)
    {
        $video = TrainingVideo::active()->with('uploader')->findOrFail($id);
        
        // Increment views
        $video->incrementViews();

        // Get related videos
        $relatedVideos = TrainingVideo::active()
            ->where('category', $video->category)
            ->where('id', '!=', $video->id)
            ->limit(6)
            ->get();

        // Check if user can manage videos
        $canManage = auth()->check() && auth()->user()->hasRole(['Admin', 'Super Admin']);

        return view('training-videos.show', compact('video', 'relatedVideos', 'canManage'));
    }

    /**
     * Show video management page (Admin/Super Admin only)
     */
    public function manage()
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'This action is unauthorized.');
        }

        // Check if user has the required role
        if (!auth()->user()->hasRole(['Admin', 'Super Admin'])) {
            abort(403, 'This action is unauthorized.');
        }
        
        $videos = TrainingVideo::with('uploader')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('training-videos.manage', compact('videos'));
    }

    /**
     * Show create video form
     */
    public function create()
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'This action is unauthorized.');
        }

        // Check if user has the required role
        if (!auth()->user()->hasRole(['Admin', 'Super Admin'])) {
            abort(403, 'This action is unauthorized.');
        }
        
        return view('training-videos.create');
    }

    /**
     * Store new video
     */
    public function store(Request $request)
    {
        // Simple role check
        $user = auth()->user();
        
        if (!$user) {
            abort(403, 'This action is unauthorized.');
        }

        // Check if user has the required role
        if (!$user->hasRole(['Admin', 'Super Admin'])) {
            abort(403, 'This action is unauthorized.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'video_file' => 'required|file|mimes:mp4,avi,mov,wmv|max:102400',
            'thumbnail_file' => 'nullable|file|mimes:jpeg,jpg,png,gif|max:5120',
            'category' => 'required|string|max:100',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'duration_minutes' => 'required|integer|min:1|max:999',
            'instructor_name' => 'required|string|max:255',
        ]);

        // Handle video file upload
        $videoPath = null;
        if ($request->hasFile('video_file')) {
            $videoFile = $request->file('video_file');
            $videoName = time() . '_' . $videoFile->getClientOriginalName();
            $videoPath = $videoFile->storeAs('videos', $videoName, 'public');
        }

        // Handle thumbnail file upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail_file')) {
            $thumbnailFile = $request->file('thumbnail_file');
            $thumbnailName = time() . '_' . $thumbnailFile->getClientOriginalName();
            $thumbnailPath = $thumbnailFile->storeAs('thumbnails', $thumbnailName, 'public');
        }

        $video = TrainingVideo::create([
            'title' => $request->title,
            'description' => $request->description,
            'video_url' => $videoPath ? asset('storage/' . $videoPath) : null,
            'thumbnail_url' => $thumbnailPath ? asset('storage/' . $thumbnailPath) : null,
            'category' => $request->category,
            'difficulty_level' => $request->difficulty_level,
            'duration_minutes' => $request->duration_minutes,
            'instructor_name' => $request->instructor_name,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('training-videos.manage')
            ->with('success', 'تم إضافة الفيديو بنجاح');
    }

    /**
     * Show edit video form
     */
    public function edit($id)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'This action is unauthorized.');
        }

        // Check if user has the required role
        if (!auth()->user()->hasRole(['Admin', 'Super Admin'])) {
            abort(403, 'This action is unauthorized.');
        }
        
        $video = TrainingVideo::findOrFail($id);
        
        return view('training-videos.edit', compact('video'));
    }

    /**
     * Update video
     */
    public function update(Request $request, $id)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'This action is unauthorized.');
        }

        // Check if user has the required role
        if (!auth()->user()->hasRole(['Admin', 'Super Admin'])) {
            abort(403, 'This action is unauthorized.');
        }

        $video = TrainingVideo::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'video_url' => 'required|string|max:500',
            'thumbnail_url' => 'nullable|string|max:500',
            'category' => 'required|string|max:100',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'duration_minutes' => 'required|integer|min:1|max:999',
            'instructor_name' => 'required|string|max:255',
        ]);

        $video->update($request->all());

        return redirect()->route('training-videos.manage')
            ->with('success', 'تم تحديث الفيديو بنجاح');
    }

    /**
     * Toggle video status
     */
    public function toggleStatus($id)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'This action is unauthorized.');
        }

        // Check if user has the required role
        if (!auth()->user()->hasRole(['Admin', 'Super Admin'])) {
            abort(403, 'This action is unauthorized.');
        }

        $video = TrainingVideo::findOrFail($id);
        $video->is_active = !$video->is_active;
        $video->save();

        return response()->json([
            'success' => true,
            'message' => $video->is_active ? 'تم تفعيل الفيديو' : 'تم تعطيل الفيديو'
        ]);
    }

    /**
     * Delete video
     */
    public function destroy($id)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'This action is unauthorized.');
        }

        // Check if user has the required role
        if (!auth()->user()->hasRole(['Admin', 'Super Admin'])) {
            abort(403, 'This action is unauthorized.');
        }

        $video = TrainingVideo::findOrFail($id);
        $video->delete();

        return redirect()->route('training-videos.manage')
            ->with('success', 'تم حذف الفيديو بنجاح');
    }
}
