@extends('layouts.app')

@section('title', 'المصروفات - Zeus Gym')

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
    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }
    .btn-danger:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-2px);
    }
</style>
@endsection

@section('nav-buttons')
<a href="{{ route('admin.control-panel') }}" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
    <i class="fas fa-arrow-right ml-2"></i>العودة للوحة التحكم
</a>
@endsection

@section('content')
<div class="container mx-auto p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-bold gradient-text mb-2">المصروفات</h2>
            <p class="text-gray-400">إدارة مصروفات الجيم وضبط الحدود الشهرية</p>
        </div>
        <a href="{{ route('admin.expenses.create') }}" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
            <i class="fas fa-plus ml-2"></i>إضافة مصروف جديد
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500 bg-opacity-20 text-green-400 p-4 rounded-lg mb-6">
            <i class="fas fa-check-circle ml-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500 bg-opacity-20 text-red-400 p-4 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle ml-2"></i>{{ session('error') }}
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="glass-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-white font-semibold">إجمالي المصروفات هذا الشهر</h3>
                <div class="w-12 h-12 bg-red-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-red-400 text-xl"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-red-400">{{ number_format($totalThisMonth, 2) }} ج.م</div>
        </div>
        <div class="glass-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-white font-semibold">عدد التصنيفات</h3>
                <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tags text-blue-400 text-xl"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-blue-400">{{ $categories->count() }}</div>
        </div>
        <div class="glass-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-white font-semibold">إجمالي المصروفات</h3>
                <div class="w-12 h-12 bg-purple-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-purple-400 text-xl"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-purple-400">{{ number_format($expenses->total()) }} معاملة</div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="glass-card rounded-xl p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-semibold text-white">التصنيفات</h3>
            <button onclick="document.getElementById('addCategoryModal').classList.remove('hidden')" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                <i class="fas fa-plus ml-2"></i>إضافة تصنيف
            </button>
        </div>
        <div class="flex flex-wrap gap-3">
            @forelse($categories as $category)
                <div class="bg-gray-800 bg-opacity-50 rounded-lg px-4 py-2 flex items-center gap-2">
                    <span class="text-white">{{ $category->name }}</span>
                    <span class="text-gray-400 text-sm">({{ $category->expenses_count }})</span>
                    @if($category->expenses_count == 0)
                        <form action="{{ route('admin.expenses.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('حذف التصنيف؟')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-300 mr-2"><i class="fas fa-times text-xs"></i></button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-gray-400">لا توجد تصنيفات</p>
            @endforelse
        </div>
    </div>

    <!-- Add Category Modal -->
    <div id="addCategoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" onclick="if(event.target===this)this.classList.add('hidden')">
        <div class="glass-card rounded-xl p-6 w-full max-w-md m-4">
            <h3 class="text-xl font-semibold text-white mb-4">إضافة تصنيف جديد</h3>
            <form action="{{ route('admin.expenses.categories.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-300 text-sm font-medium mb-2">اسم التصنيف</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-700 text-white focus:border-blue-500 focus:outline-none">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-300 text-sm font-medium mb-2">وصف (اختياري)</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-700 text-white focus:border-blue-500 focus:outline-none"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary px-6 py-2 rounded-lg text-white">حفظ</button>
                    <button type="button" onclick="document.getElementById('addCategoryModal').classList.add('hidden')" class="px-6 py-2 rounded-lg text-gray-400 hover:text-white border border-gray-700">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Expenses Table -->
    <div class="glass-card rounded-xl p-6">
        <h3 class="text-xl font-semibold text-white mb-6">سجل المصروفات</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="text-right text-gray-400 border-b border-gray-700">
                    <tr>
                        <th class="pb-3 text-sm">المنتج</th>
                        <th class="pb-3 text-sm">التصنيف</th>
                        <th class="pb-3 text-sm">السعر</th>
                        <th class="pb-3 text-sm">الحد الأقصى/شهر</th>
                        <th class="pb-3 text-sm">تاريخ الشراء</th>
                        <th class="pb-3 text-sm">ملاحظات</th>
                        <th class="pb-3 text-sm">تحكم</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @forelse($expenses as $expense)
                        <tr class="border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30">
                            <td class="py-3 font-medium">{{ $expense->product_name }}</td>
                            <td class="py-3"><span class="bg-gray-700 bg-opacity-50 px-2 py-1 rounded text-sm">{{ $expense->category->name }}</span></td>
                            <td class="py-3 text-red-400 font-medium">{{ number_format($expense->price, 2) }} ج.م</td>
                            <td class="py-3">{{ $expense->monthly_limit ? number_format($expense->monthly_limit, 2) . ' ج.م' : '—' }}</td>
                            <td class="py-3">{{ $expense->purchase_date->format('Y-m-d') }}</td>
                            <td class="py-3 text-gray-400 text-sm">{{ $expense->notes ?? '—' }}</td>
                            <td class="py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.expenses.edit', $expense) }}" class="text-blue-400 hover:text-blue-300"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('حذف هذا المصروف؟')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500">
                                <i class="fas fa-receipt text-3xl mb-3"></i>
                                <p>لا توجد مصروفات مسجلة</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $expenses->links() }}
        </div>
    </div>
</div>
@endsection
