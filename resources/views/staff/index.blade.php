@extends('layouts.app')

@section('title', 'Trainer Management')

@section('nav-buttons')
<a href="{{ route('admin.control-panel') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
    <i class="fas fa-arrow-left ml-2"></i>العودة للوحة التحكم
</a>
@endsection

@section('content')
<div class="container mx-auto p-6">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-500 bg-opacity-20 border border-green-500 text-green-400 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-500 bg-opacity-20 border border-red-500 text-red-400 rounded-lg">
            {{ session('error') }}
        </div>
    @endif
    
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-500 bg-opacity-20 border border-red-500 text-red-400 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="glass-morphism-dark rounded-xl p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-white mb-2">إدارة المدربين</h2>
                <p class="text-gray-400">إدارة وحساب مدربي الجيم وتتبع الحضور</p>
            </div>
            <a href="{{ route('staff.create') }}" class="btn-primary px-4 py-2 rounded-lg text-white font-medium">
                <i class="fas fa-plus ml-2"></i>إضافة مدرب جديد
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="glass-morphism-dark rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-blue-400">{{ $staff->total() }}</div>
                <p class="text-gray-400 text-sm">إجمالي المدربين</p>
            </div>
            <div class="glass-morphism-dark rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-green-400">{{ $staff->filter(function($m) { return $m->userable && $m->userable->attendance && $m->userable->attendance->count() > 0 && $m->userable->attendance->first()->status == 'present'; })->count() }}</div>
                <p class="text-gray-400 text-sm">حاضرين اليوم</p>
            </div>
            <div class="glass-morphism-dark rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-yellow-400">{{ $staff->filter(function($m) { return $m->userable && $m->userable->attendance && $m->userable->attendance->count() > 0 && $m->userable->attendance->first()->status == 'late'; })->count() }}</div>
                <p class="text-gray-400 text-sm">متأخرين</p>
            </div>
            <div class="glass-morphism-dark rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-red-400">{{ $staff->filter(function($m) { return !$m->userable || !$m->userable->attendance || $m->userable->attendance->count() == 0; })->count() }}</div>
                <p class="text-gray-400 text-sm">لم يسجلوا بعد</p>
            </div>
        </div>

        <!-- Trainers Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-white">
                <thead>
                    <tr class="border-b border-gray-700">
                        <th class="text-right py-3 px-4">الاسم</th>
                        <th class="text-right py-3 px-4">البريد الإلكتروني</th>
                        <th class="text-right py-3 px-4">الهاتف</th>
                        <th class="text-right py-3 px-4">التخصص</th>
                        <th class="text-right py-3 px-4">الراتب</th>
                        <th class="text-right py-3 px-4">ساعات العمل</th>
                        <th class="text-right py-3 px-4">الحالة اليوم</th>
                        <th class="text-right py-3 px-4">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                        <tr class="border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30 transition-colors">
                            <td class="py-3 px-4 font-medium">{{ $member->userable->name ?? $member->email }}</td>
                            <td class="py-3 px-4 text-gray-300">{{ $member->email }}</td>
                            <td class="py-3 px-4 text-gray-300">{{ $member->userable->phone ?? 'غير محدد' }}</td>
                            <td class="py-3 px-4 text-blue-400">{{ $member->userable->specialization ?? 'غير محدد' }}</td>
                            <td class="py-3 px-4 text-green-400">${{ number_format($member->userable->salary ?? 0, 2) }}</td>
                            <td class="py-3 px-4 text-gray-300">{{ $member->userable->work_start_time ?? '' }} - {{ $member->userable->work_end_time ?? '' }}</td>
                            <td class="py-3 px-4">
                                @if($member->userable && $member->userable->attendance && $member->userable->attendance->count() > 0)
                                    @php
                                        $status = $member->userable->attendance->first()->status;
                                        $colorClass = $status == 'present' ? 'bg-green-500' : ($status == 'late' ? 'bg-yellow-500' : 'bg-red-500');
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-opacity-20 {{ $colorClass }} {{ $colorClass }}-text">
                                        {{ $status == 'present' ? 'حاضر' : ($status == 'late' ? 'متأخر' : 'غائب') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-500 bg-opacity-20 text-gray-400">
                                        لم يسجل بعد
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2 space-x-reverse">
                                    <a href="{{ route('staff.show', $member) }}" class="text-blue-400 hover:text-blue-300 transition-colors" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('staff.edit', $member) }}" class="text-yellow-400 hover:text-yellow-300 transition-colors" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('staff.destroy', $member) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟')" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-400">
                                <i class="fas fa-users text-4xl mb-2"></i>
                                <p>لا يوجد موظفين حالياً</p>
                                <a href="{{ route('staff.create') }}" class="text-blue-400 hover:text-blue-300">
                                    <i class="fas fa-plus ml-1"></i>إضافة أول موظف
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($staff->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $staff->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
