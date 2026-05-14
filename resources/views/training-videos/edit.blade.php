<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تعديل الفيديو - Zeus Gym</title>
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

        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
            outline: none;
        }

        .form-select {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .form-select:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #3b82f6;
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
            outline: none;
        }

        .form-select option {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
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
                <a href="{{ route('training-videos.manage') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-arrow-right ml-2"></i>العودة للإدارة
                </a>
                <a href="{{ route('account.dashboard') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-home ml-2"></i>الرئيسية
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6 max-w-4xl">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold gradient-text mb-2">تعديل الفيديو</h2>
            <p class="text-gray-400">تعديل بيانات الفيديو: {{ $video->title }}</p>
        </div>

        <!-- Form -->
        <div class="glass-morphism-dark rounded-xl p-6">
            <form action="{{ route('training-videos.update', $video->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Title -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">عنوان الفيديو *</label>
                    <input 
                        type="text" 
                        name="title" 
                        required
                        value="{{ $video->title }}"
                        class="form-input w-full px-4 py-3 rounded-lg text-white"
                        placeholder="أدخل عنوان الفيديو"
                    >
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">الوصف</label>
                    <textarea 
                        name="description" 
                        rows="4"
                        class="form-input w-full px-4 py-3 rounded-lg text-white"
                        placeholder="أدخل وصف الفيديو (اختياري)"
                    >{{ $video->description ?? '' }}</textarea>
                </div>

                <!-- Video URL -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">رابط الفيديو *</label>
                    <input 
                        type="url" 
                        name="video_url" 
                        required
                        value="{{ $video->video_url }}"
                        class="form-input w-full px-4 py-3 rounded-lg text-white"
                        placeholder="https://www.youtube.com/watch?v=... أو رابط مباشر للفيديو"
                    >
                    <p class="text-gray-400 text-sm mt-2">يمكنك إضافة رابط YouTube أو رابط مباشر للفيديو (MP4)</p>
                </div>

                <!-- Thumbnail URL -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">رابط الصورة المصغرة</label>
                    <input 
                        type="url" 
                        name="thumbnail_url"
                        value="{{ $video->thumbnail_url ?? '' }}"
                        class="form-input w-full px-4 py-3 rounded-lg text-white"
                        placeholder="https://example.com/thumbnail.jpg (اختياري)"
                    >
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">الفئة *</label>
                        <input 
                            type="text" 
                            name="category" 
                            required
                            value="{{ $video->category }}"
                            class="form-input w-full px-4 py-3 rounded-lg text-white"
                            placeholder="مثال: تمارين القوة، كارديو، شد البطن"
                        >
                    </div>

                    <!-- Difficulty Level -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">مستوى الصعوبة *</label>
                        <select name="difficulty_level" required class="form-select w-full px-4 py-3 rounded-lg text-white">
                            <option value="">اختر المستوى</option>
                            <option value="beginner" {{ $video->difficulty_level == 'beginner' ? 'selected' : '' }}>مبتدئ</option>
                            <option value="intermediate" {{ $video->difficulty_level == 'intermediate' ? 'selected' : '' }}>متوسط</option>
                            <option value="advanced" {{ $video->difficulty_level == 'advanced' ? 'selected' : '' }}>متقدم</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Duration -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">المدة (بالدقائق) *</label>
                        <input 
                            type="number" 
                            name="duration_minutes" 
                            required
                            min="1"
                            max="999"
                            value="{{ $video->duration_minutes }}"
                            class="form-input w-full px-4 py-3 rounded-lg text-white"
                            placeholder="مثال: 30"
                        >
                    </div>

                    <!-- Instructor Name -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">اسم المدرب *</label>
                        <input 
                            type="text" 
                            name="instructor_name" 
                            required
                            value="{{ $video->instructor_name }}"
                            class="form-input w-full px-4 py-3 rounded-lg text-white"
                            placeholder="أدخل اسم المدرب"
                        >
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex space-x-4 space-x-reverse">
                    <button type="submit" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-save ml-2"></i>تحديث الفيديو
                    </button>
                    <a href="{{ route('training-videos.manage') }}" class="btn-secondary px-6 py-3 rounded-lg text-white font-medium block text-center">
                        <i class="fas fa-times ml-2"></i>إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

