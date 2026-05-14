@extends('layouts.app')

@section('title', 'إضافة فيديو جديد')

@section('nav-buttons')
<a href="{{ route('training-videos.index') }}" class="btn-secondary px-6 py-2 rounded-lg text-white font-medium">
    <i class="fas fa-video ml-2"></i>الفيديوهات
</a>
@endsection

@section('content')
<div class="container mx-auto p-6">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold gradient-text mb-2">إضافة فيديو جديد</h2>
        <p class="text-gray-400">أضف فيديو تدريب جديد للمكتبة</p>
    </div>

    <!-- Form -->
    <div class="glass-morphism-dark rounded-xl p-8">
        <form action="{{ route('training-videos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-300 mb-2">
                    عنوان الفيديو <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    required
                    class="form-input w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                    placeholder="أدخل عنوان الفيديو"
                >
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                    الوصف
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="4"
                    class="form-textarea w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                    placeholder="أدخل وصف الفيديو"
                ></textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Video Upload -->
            <div>
                <label for="video_file" class="block text-sm font-medium text-gray-300 mb-2">
                    رفع الفيديو <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="file" 
                        id="video_file" 
                        name="video_file" 
                        accept="video/*"
                        required
                        class="form-input w-full px-4 py-3 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700"
                    >
                    <div id="video-preview" class="mt-2 hidden">
                        <video class="w-full max-w-md rounded-lg" controls></video>
                    </div>
                </div>
                @error('video_file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-400 text-sm mt-1">الصيغ المسموحة: MP4, AVI, MOV, WMV (الحد الأقصى: 100MB)</p>
            </div>

            <!-- Thumbnail Upload -->
            <div>
                <label for="thumbnail_file" class="block text-sm font-medium text-gray-300 mb-2">
                    رفع الصورة المصغرة
                </label>
                <div class="relative">
                    <input 
                        type="file" 
                        id="thumbnail_file" 
                        name="thumbnail_file" 
                        accept="image/*"
                        class="form-input w-full px-4 py-3 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700"
                    >
                    <div id="thumbnail-preview" class="mt-2 hidden">
                        <img class="w-full max-w-xs rounded-lg" alt="Thumbnail preview">
                    </div>
                </div>
                @error('thumbnail_file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-400 text-sm mt-1">الصيغ المسموحة: JPG, PNG, GIF (الحد الأقصى: 5MB)</p>
            </div>

            <!-- Category and Difficulty -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-300 mb-2">
                        الفئة <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="category" 
                        name="category" 
                        required
                        class="form-select w-full px-4 py-3 rounded-lg text-white focus:outline-none"
                    >
                        <option value="">اختر الفئة</option>
                        <option value="bodybuilding">بناء الأجسام</option>
                        <option value="cardio">كارديو</option>
                        <option value="strength">قوة</option>
                        <option value="flexibility">مرونة</option>
                        <option value="nutrition">تغذية</option>
                        <option value="recovery">استشفاء</option>
                    </select>
                    @error('category')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Difficulty Level -->
                <div>
                    <label for="difficulty_level" class="block text-sm font-medium text-gray-300 mb-2">
                        مستوى الصعوبة <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="difficulty_level" 
                        name="difficulty_level" 
                        required
                        class="form-select w-full px-4 py-3 rounded-lg text-white focus:outline-none"
                    >
                        <option value="">اختر المستوى</option>
                        <option value="beginner">مبتدئ</option>
                        <option value="intermediate">متوسط</option>
                        <option value="advanced">متقدم</option>
                    </select>
                    @error('difficulty_level')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Duration and Instructor -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Duration -->
                <div>
                    <label for="duration_minutes" class="block text-sm font-medium text-gray-300 mb-2">
                        المدة (بالدقائق) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="duration_minutes" 
                        name="duration_minutes" 
                        required
                        min="1"
                        max="999"
                        class="form-input w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                        placeholder="30"
                    >
                    @error('duration_minutes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Instructor Name -->
                <div>
                    <label for="instructor_name" class="block text-sm font-medium text-gray-300 mb-2">
                        اسم المدرب <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="instructor_name" 
                        name="instructor_name" 
                        required
                        class="form-input w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                        placeholder="أدخل اسم المدرب"
                    >
                    @error('instructor_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-4 space-x-reverse">
                <a href="{{ route('training-videos.index') }}" class="btn-secondary px-6 py-3 rounded-lg text-white font-medium">
                    <i class="fas fa-times ml-2"></i>إلغاء
                </a>
                <button type="submit" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                    <i class="fas fa-save ml-2"></i>حفظ الفيديو
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
    .form-input {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .form-input:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-select {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .form-select:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-textarea {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .form-textarea:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>
@endsection

@section('scripts')
<script>
    // File preview functionality
    const videoFileInput = document.getElementById('video_file');
    const thumbnailFileInput = document.getElementById('thumbnail_file');
    const videoPreview = document.getElementById('video-preview');
    const thumbnailPreview = document.getElementById('thumbnail-preview');

    // Video preview
    videoFileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const video = videoPreview.querySelector('video');
            video.src = URL.createObjectURL(file);
            videoPreview.classList.remove('hidden');
        } else {
            videoPreview.classList.add('hidden');
        }
    });

    // Thumbnail preview
    thumbnailFileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const img = thumbnailPreview.querySelector('img');
            img.src = URL.createObjectURL(file);
            thumbnailPreview.classList.remove('hidden');
        } else {
            thumbnailPreview.classList.add('hidden');
        }
    });

    // Auto-save draft functionality (excluding files)
    let autoSaveTimer;
    const form = document.querySelector('form');
    
    function autoSave() {
        const formData = new FormData(form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            if (value instanceof File) {
                data[key] = value.name; // Just save filename, not the file itself
            } else {
                data[key] = value;
            }
        }
        
        localStorage.setItem('video_draft', JSON.stringify(data));
    }

    // Auto-save on input change
    form.addEventListener('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(autoSave, 1000);
    });

    // Load draft on page load (excluding files)
    window.addEventListener('load', function() {
        const draft = localStorage.getItem('video_draft');
        if (draft) {
            const data = JSON.parse(draft);
            
            Object.keys(data).forEach(key => {
                if (key !== 'video_file' && key !== 'thumbnail_file') {
                    const input = form.querySelector(`[name="${key}"]`);
                    if (input) {
                        input.value = data[key];
                    }
                }
            });
        }
    });

    // Clear draft on successful submit
    form.addEventListener('submit', function() {
        localStorage.removeItem('video_draft');
    });
</script>
@endsection
