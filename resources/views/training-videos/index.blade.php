@extends('layouts.app')

@section('title', 'فيديوهات التدريب')

@section('nav-buttons')
@if($canManage)
<a href="{{ route('training-videos.create') }}" class="btn-primary px-6 py-2 rounded-lg text-white font-medium">
    <i class="fas fa-plus ml-2"></i>إضافة فيديو جديد
</a>
@endif
<a href="/training-videos" class="btn-secondary px-6 py-2 rounded-lg text-white font-medium">
    <i class="fas fa-video ml-2"></i>عرض جميع الفيديوهات
</a>
@endsection

@section('content')
<div class="container mx-auto p-6">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold gradient-text mb-2">فيديوهات التدريب</h2>
        <p class="text-gray-400">تعلم تقنيات التدريب الصحيحة من المدربين المحترفين</p>
    </div>

    <!-- Search and Filters -->
    <div class="glass-morphism-dark rounded-xl p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <div class="relative">
                    <input 
                        type="text" 
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="البحث بالاسم، المدرب، أو الوصف..."
                        class="search-input w-full px-4 py-3 pr-10 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                    >
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            
            <!-- Category Filter -->
            <div>
                <select name="category" class="filter-select w-full px-4 py-3 rounded-lg text-white focus:outline-none">
                    <option value="">جميع الفئات</option>
                    @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Difficulty Filter -->
            <div>
                <select name="difficulty" class="filter-select w-full px-4 py-3 rounded-lg text-white focus:outline-none">
                    <option value="">جميع المستويات</option>
                    <option value="beginner" {{ request('difficulty') == 'beginner' ? 'selected' : '' }}>مبتدئ</option>
                    <option value="intermediate" {{ request('difficulty') == 'intermediate' ? 'selected' : '' }}>متوسط</option>
                    <option value="advanced" {{ request('difficulty') == 'advanced' ? 'selected' : '' }}>متقدم</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Videos Grid -->
    @if($videos->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($videos as $video)
        <div class="video-card glass-morphism-dark rounded-xl overflow-hidden" onclick="window.location.href='{{ route('training-videos.show', $video->id) }}'">
            <!-- Video Thumbnail -->
            <div class="relative">
                @if($video->thumbnail_url)
                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="video-thumbnail w-full">
                @else
                <div class="video-thumbnail w-full bg-gray-800 flex items-center justify-center">
                    <i class="fas fa-play-circle text-4xl text-gray-600"></i>
                </div>
                @endif
                
                <!-- Play Overlay -->
                <div class="play-overlay">
                    <div class="play-button">
                        <i class="fas fa-play text-white text-xl ml-1"></i>
                    </div>
                </div>
                
                <!-- Duration Badge -->
                <div class="absolute bottom-2 right-2 bg-black bg-opacity-75 px-2 py-1 rounded text-xs">
                    {{ $video->duration_minutes }} دقيقة
                </div>
            </div>

            <!-- Video Info -->
            <div class="p-4">
                <h3 class="text-lg font-semibold text-white mb-2 line-clamp-2">{{ $video->title }}</h3>
                
                @if($video->description)
                <p class="text-gray-400 text-sm mb-3 line-clamp-2">{{ $video->description }}</p>
                @endif
                
                <div class="flex items-center justify-between mb-3">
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
                    <span class="text-gray-400 text-sm">{{ $video->category }}</span>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-400">
                    <span><i class="fas fa-user ml-1"></i>{{ $video->instructor_name }}</span>
                    <span><i class="fas fa-eye ml-1"></i>{{ number_format($video->views_count) }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        {{ $videos->links() }}
    </div>
    @else
    <div class="text-center py-12">
        <i class="fas fa-video text-gray-400 text-6xl mb-4"></i>
        <h3 class="text-xl font-semibold text-white mb-2">لا توجد فيديوهات</h3>
        <p class="text-gray-400">لم يتم العثور على فيديوهات تطابق معايير البحث</p>
    </div>
    @endif
</div>
@endsection

@section('styles')
<style>
    .video-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .video-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.3);
    }

    .video-thumbnail {
        aspect-ratio: 16/9;
        object-fit: cover;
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

    .play-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .video-card:hover .play-overlay {
        opacity: 1;
    }

    .play-button {
        width: 60px;
        height: 60px;
        background: rgba(59, 130, 246, 0.8);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .play-button:hover {
        background: rgba(59, 130, 246, 1);
        transform: scale(1.1);
    }

    .search-input {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .search-input:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .filter-select {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .filter-select:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>
@endsection

@section('scripts')
<script>
    // Auto-submit filters on change
    document.querySelectorAll('select[name="category"], select[name="difficulty"]').forEach(select => {
        select.addEventListener('change', function() {
            const url = new URL(window.location);
            url.searchParams.set(select.name, select.value);
            window.location.href = url.toString();
        });
    });

    // Search on Enter key
    document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const url = new URL(window.location);
            if (this.value) {
                url.searchParams.set('search', this.value);
            } else {
                url.searchParams.delete('search');
            }
            window.location.href = url.toString();
        }
    });
</script>
@endsection
