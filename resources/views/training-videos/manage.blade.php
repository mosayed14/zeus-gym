<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إدارة الفيديوهات - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
        }

        .glass-morphism-dark {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }

        .video-row {
            transition: all 0.3s ease;
        }

        .video-row:hover {
            background: rgba(59, 130, 246, 0.05);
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

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transition: all 0.3s ease;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="text-white">
    <!-- Navigation -->
    <nav class="glass-morphism-dark p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 space-x-reverse">
                <i class="fas fa-dumbbell text-blue-500 text-2xl"></i>
                <h1 class="text-2xl font-bold gradient-text">Zeus Gym</h1>
            </div>
            <div class="flex space-x-4 space-x-reverse">
                <a href="{{ route('training-videos.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-video ml-2"></i>عرض الفيديوهات
                </a>
                <a href="{{ route('account.dashboard') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-home ml-2"></i>الرئيسية
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold gradient-text mb-2">إدارة الفيديوهات</h2>
                <p class="text-gray-400">إضافة وتعديل وحذف فيديوهات التدريب</p>
            </div>
            <a href="{{ route('training-videos.create') }}" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                <i class="fas fa-plus ml-2"></i>إضافة فيديو جديد
            </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-blue-400 mb-2">{{ $videos->total() }}</div>
                <p class="text-gray-400">إجمالي الفيديوهات</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-green-400 mb-2">{{ $videos->where('is_active', true)->count() }}</div>
                <p class="text-gray-400">نشط</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-yellow-400 mb-2">{{ $videos->sum('views_count') }}</div>
                <p class="text-gray-400">إجمالي المشاهدات</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-purple-400 mb-2">{{ $videos->avg('duration_minutes') ?? 0 }}</div>
                <p class="text-gray-400">متوسط المدة (دقيقة)</p>
            </div>
        </div>

        <!-- Videos Table -->
        <div class="glass-morphism-dark rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800 bg-opacity-50">
                        <tr>
                            <th class="text-right text-gray-400 p-3">الفيديو</th>
                            <th class="text-right text-gray-400 p-3">الفئة</th>
                            <th class="text-right text-gray-400 p-3">المستوى</th>
                            <th class="text-right text-gray-400 p-3">المدرب</th>
                            <th class="text-right text-gray-400 p-3">المشاهدات</th>
                            <th class="text-right text-gray-400 p-3">الحالة</th>
                            <th class="text-right text-gray-400 p-3">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $video)
                        <tr class="video-row border-b border-gray-700">
                            <td class="p-3">
                                <div class="flex items-center">
                                    @if($video->thumbnail_url)
                                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="w-16 h-10 object-cover rounded ml-3">
                                    @else
                                    <div class="w-16 h-10 bg-gray-800 rounded ml-3 flex items-center justify-center">
                                        <i class="fas fa-video text-gray-600"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <p class="text-white font-medium">{{ $video->title }}</p>
                                        <p class="text-gray-400 text-sm">{{ $video->duration_minutes }} دقيقة</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3">
                                <span class="text-gray-300">{{ $video->category }}</span>
                            </td>
                            <td class="p-3">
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
                            </td>
                            <td class="p-3 text-gray-300">{{ $video->instructor_name }}</td>
                            <td class="p-3 text-gray-300">{{ number_format($video->views_count) }}</td>
                            <td class="p-3">
                                <span class="status-badge status-{{ $video->is_active ? 'active' : 'inactive' }}">
                                    {{ $video->is_active ? 'نشط' : 'معطل' }}
                                </span>
                            </td>
                            <td class="p-3">
                                <div class="flex space-x-2 space-x-reverse">
                                    <a href="{{ route('training-videos.show', $video->id) }}" 
                                       class="text-blue-400 hover:text-blue-300" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('training-videos.edit', $video->id) }}" 
                                       class="text-yellow-400 hover:text-yellow-300" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="toggleStatus({{ $video->id }})" 
                                            class="text-green-400 hover:text-green-300" 
                                            title="{{ $video->is_active ? 'تعطيل' : 'تفعيل' }}">
                                        <i class="fas fa-{{ $video->is_active ? 'pause' : 'play' }}"></i>
                                    </button>
                                    <form action="{{ route('training-videos.destroy', $video->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-400 hover:text-red-300" 
                                                onclick="return confirm('هل أنت متأكد من حذف هذا الفيديو؟')"
                                                title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($videos->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $videos->links() }}
        </div>
        @endif
    </div>

    <script>
        function toggleStatus(videoId) {
            fetch(`/admin/training-videos/toggle-status/${videoId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('حدث خطأ: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        }
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

