@extends('layouts.app')

@section('title', 'إضافة مصروف - Zeus Gym')

@section('styles')
<style>
    .glass-card {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    }
    .gradient-text {
        background: linear-gradient(135deg, #3b82f6, #1e40af, #60a5fa);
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
    .form-input {
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    .form-input:focus {
        border-color: #3b82f6;
        outline: none;
    }
</style>
@endsection

@section('nav-buttons')
<a href="{{ route('admin.expenses.index') }}" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
    <i class="fas fa-arrow-right ml-2"></i>العودة
</a>
@endsection

@section('content')
<div class="container mx-auto p-6 max-w-2xl">
    <div class="mb-8">
        <h2 class="text-3xl font-bold gradient-text mb-2">إضافة مصروف جديد</h2>
        <p class="text-gray-400">سجل منتج أو خدمة تم شراؤها للجيم</p>
    </div>

    @if(session('error'))
        <div class="bg-red-500 bg-opacity-20 text-red-400 p-4 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle ml-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="glass-card rounded-xl p-8">
        <form action="{{ route('admin.expenses.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">اسم المنتج *</label>
                <input type="text" name="product_name" value="{{ old('product_name') }}" required
                    class="form-input w-full px-4 py-3 rounded-lg text-white" placeholder="مثال: دمبلز, جهاز جري, كابلات...">
                @error('product_name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">التصنيف *</label>
                <select name="category_id" required
                    class="form-input w-full px-4 py-3 rounded-lg text-white">
                    <option value="">اختر التصنيف</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">السعر *</label>
                    <input type="number" name="price" value="{{ old('price') }}" step="0.01" required
                        class="form-input w-full px-4 py-3 rounded-lg text-white" placeholder="0.00">
                    @error('price') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">الحد الأقصى الشهري (اختياري)</label>
                    <input type="number" name="monthly_limit" value="{{ old('monthly_limit') }}" step="0.01"
                        class="form-input w-full px-4 py-3 rounded-lg text-white" placeholder="حد أقصى للسعر شهرياً">
                    <p class="text-gray-500 text-xs mt-1">سيتم منع الإضافة إذا تجاوزت الحد</p>
                    @error('monthly_limit') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">تاريخ الشراء *</label>
                <input type="date" name="purchase_date" value="{{ old('purchase_date', now()->format('Y-m-d')) }}" required
                    class="form-input w-full px-4 py-3 rounded-lg text-white">
                @error('purchase_date') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات (اختياري)</label>
                <textarea name="notes" rows="3" class="form-input w-full px-4 py-3 rounded-lg text-white"
                    placeholder="تفاصيل إضافية...">{{ old('notes') }}</textarea>
                @error('notes') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary px-8 py-3 rounded-lg text-white font-medium">
                    <i class="fas fa-save ml-2"></i>حفظ المصروف
                </button>
                <a href="{{ route('admin.expenses.index') }}" class="px-8 py-3 rounded-lg text-gray-400 hover:text-white border border-gray-700">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
