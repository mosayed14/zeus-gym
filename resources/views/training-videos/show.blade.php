@extends('layouts.app')

@section('title', $video->title)

@section('nav-buttons')
<a href="{{ route('training-videos.index') }}" class="btn-secondary px-6 py-2 rounded-lg text-white font-medium">
    <i class="fas fa-video ml-2"></i>الفيديوهات
</a>
@if($canManage)
<a href="{{ route('training-videos.edit', $video->id) }}" class="btn-primary px-6 py-2 rounded-lg text-white font-medium">
    <i class="fas fa-edit ml-2"></i>تعديل
</a>
@endif
@endsection

@section('content')
<div class="container mx-auto p-6">
    <!-- Video Player Section -->
    <div class="glass-morphism-dark rounded-xl overflow-hidden mb-8">
        <div class="video-container">
            @if(str_contains($video->video_url, 'storage/'))
                <!-- Local Video File -->
                <video 
                    controls 
                    preload="metadata"
                    class="w-full h-full"
                    poster="{{ $video->thumbnail_url ?? asset('images/default-video-poster.jpg') }}"
                >
                    <source src="{{ $video->video_url }}" type="video/mp4">
                    <source src="{{ $video->video_url }}" type="video/webm">
                    <source src="{{ $video->video_url }}" type="video/ogg">
                    متصفحك لا يدعم تشغيل الفيديو.
                </video>
            @else
                <!-- External Video (YouTube, etc.) -->
                <iframe 
                    src="{{ $video->video_url }}" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen
                    class="w-full h-full"
                ></iframe>
            @endif
        </div>
        
        <!-- Video Controls -->
        <div class="p-4 border-t border-gray-700">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <h1 class="text-2xl font-bold text-white">{{ $video->title }}</h1>
                    <span class="difficulty-badge difficulty-{{ $video->difficulty_level }}">
                        @switch($video->difficulty_level)
                            @case('beginner')
                                مبتدئ
                                @break
                            @case('intermediate')
                                متوسط
                                @break
                            @case('advanced')
                                متقدم
                                @break
                        @endswitch
                    </span>
                </div>
                
                <div class="flex items-center space-x-3 space-x-reverse">
                    @if(str_contains($video->video_url, 'storage/'))
                    <a href="{{ $video->video_url }}" 
                       download="{{ $video->title }}.mp4" 
                       class="btn-secondary px-4 py-2 rounded-lg text-white font-medium text-sm">
                        <i class="fas fa-download ml-2"></i>تحميل
                    </a>
                    @endif
                    <button onclick="toggleFullscreen()" class="btn-secondary px-4 py-2 rounded-lg text-white font-medium text-sm">
                        <i class="fas fa-expand ml-2"></i>ملء الشاشة
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Description -->
            <div class="glass-morphism-dark rounded-xl p-6">
                <h3 class="text-xl font-semibold text-white mb-4">الوصف</h3>
                @if($video->description)
                    <p class="text-gray-300 leading-relaxed">{{ $video->description }}</p>
                @else
                    <p class="text-gray-400">لا يوجد وصف لهذا الفيديو</p>
                @endif
            </div>

            <!-- Stats -->
            <div class="glass-morphism-dark rounded-xl p-6">
                <h3 class="text-xl font-semibold text-white mb-4">إحصائيات الفيديو</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-400">{{ number_format($video->views_count) }}</div>
                        <div class="text-sm text-gray-400">مشاهدة</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-400">{{ $video->duration_minutes }}</div>
                        <div class="text-sm text-gray-400">دقيقة</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-400">{{ $video->category }}</div>
                        <div class="text-sm text-gray-400">الفئة</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-400">
                            @switch($video->difficulty_level)
                                @case('beginner')
                                    مبتدئ
                                    @break
                                @case('intermediate')
                                    متوسط
                                    @break
                                @case('advanced')
                                    متقدم
                                    @break
                            @endswitch
                        </div>
                        <div class="text-sm text-gray-400">المستوى</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Instructor Info -->
            <div class="glass-morphism-dark rounded-xl p-6">
                <h3 class="text-xl font-semibold text-white mb-4">المدرب</h3>
                <div class="flex items-center space-x-3 space-x-reverse">
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-xl"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-white">{{ $video->instructor_name }}</div>
                        <div class="text-sm text-gray-400">مدرب محترف</div>
                    </div>
                </div>
            </div>

            <!-- Video Info -->
            <div class="glass-morphism-dark rounded-xl p-6">
                <h3 class="text-xl font-semibold text-white mb-4">معلومات الفيديو</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400">تاريخ الإضافة:</span>
                        <span class="text-white">{{ $video->created_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">الحالة:</span>
                        <span class="text-white">
                            @if($video->is_active)
                                <span class="text-green-400">نشط</span>
                            @else
                                <span class="text-red-400">غير نشط</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">الفئة:</span>
                        <span class="text-white">{{ $video->category }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">المدة:</span>
                        <span class="text-white">{{ $video->duration_minutes }} دقيقة</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($canManage)
            <div class="glass-morphism-dark rounded-xl p-6">
                <h3 class="text-xl font-semibold text-white mb-4">الإجراءات</h3>
                <div class="space-y-3">
                    <a href="{{ route('training-videos.edit', $video->id) }}" 
                       class="w-full btn-primary px-4 py-2 rounded-lg text-white font-medium text-center block">
                        <i class="fas fa-edit ml-2"></i>تعديل الفيديو
                    </a>
                    @if(str_contains($video->video_url, 'storage/'))
                    <a href="{{ $video->video_url }}" 
                       download="{{ $video->title }}.mp4" 
                       class="w-full btn-secondary px-4 py-2 rounded-lg text-white font-medium text-center block">
                        <i class="fas fa-download ml-2"></i>تحميل الفيديو
                    </a>
                    @endif
                    <form action="{{ route('training-videos.destroy', $video->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الفيديو؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-white font-medium transition-colors">
                            <i class="fas fa-trash ml-2"></i>حذف الفيديو
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .video-container {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
        background: #000;
    }

    .video-container video,
    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }

    .difficulty-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .difficulty-beginner {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.3);
    }

    .difficulty-intermediate {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.3);
    }

    .difficulty-advanced {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
</style>
@endsection

@section('scripts')
<script>
    // Toggle fullscreen
    function toggleFullscreen() {
        const videoContainer = document.querySelector('.video-container');
        const video = videoContainer.querySelector('video');
        
        if (video) {
            if (video.requestFullscreen) {
                video.requestFullscreen();
            } else if (video.webkitRequestFullscreen) {
                video.webkitRequestFullscreen();
            } else if (video.msRequestFullscreen) {
                video.msRequestFullscreen();
            }
        }
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        const video = document.querySelector('video');
        if (!video) return;

        switch(e.key) {
            case ' ':
                e.preventDefault();
                video.paused ? video.play() : video.pause();
                break;
            case 'ArrowRight':
                video.currentTime += 10;
                break;
            case 'ArrowLeft':
                video.currentTime -= 10;
                break;
            case 'ArrowUp':
                e.preventDefault();
                video.volume = Math.min(1, video.volume + 0.1);
                break;
            case 'ArrowDown':
                e.preventDefault();
                video.volume = Math.max(0, video.volume - 0.1);
                break;
            case 'f':
            case 'F':
                toggleFullscreen();
                break;
        }
    });
</script>
@endsection
