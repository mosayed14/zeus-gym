@extends('layouts.app')

@section('title', 'Trainer Details - ' . $staff->userable->name)

@section('nav-buttons')
<a href="{{ route('staff.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
    <i class="fas fa-arrow-left ml-2"></i>العودة للمدربين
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

    <div class="glass-morphism-dark rounded-xl p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-white mb-2">تفاصيل المدرب - {{ $staff->userable->name }}</h2>
                <p class="text-gray-400">عرض معلومات المدرب وسجل الحضور</p>
            </div>
            <div class="flex space-x-2 space-x-reverse">
                <a href="{{ route('staff.edit', $staff) }}" class="btn-primary px-4 py-2 rounded-lg text-white font-medium">
                    <i class="fas fa-edit ml-2"></i>تعديل
                </a>
                <a href="{{ route('staff.index') }}" class="text-gray-300 hover:text-blue-400 transition-colors px-4 py-2">
                    <i class="fas fa-arrow-left ml-2"></i>العودة
                </a>
            </div>
        </div>

        <!-- Trainer Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Personal Information -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-white mb-4">المعلومات الشخصية</h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">الاسم:</span>
                        <span class="text-white">{{ $staff->userable->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">البريد الإلكتروني:</span>
                        <span class="text-white">{{ $staff->email }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">الهاتف:</span>
                        <span class="text-white">{{ $staff->userable->phone ?? 'غير محدد' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">تاريخ الميلاد:</span>
                        <span class="text-white">{{ $staff->userable->birth_date ? $staff->userable->birth_date->format('Y-m-d') : 'غير محدد' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">الجنس:</span>
                        <span class="text-white">{{ $staff->userable->gender == 'male' ? 'ذكر' : ($staff->userable->gender == 'female' ? 'أنثى' : 'أخرى') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">العنوان:</span>
                        <span class="text-white">{{ $staff->userable->address ?? 'غير محدد' }}</span>
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-white mb-4">المعلومات المهنية</h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">التخصص:</span>
                        <span class="text-blue-400">{{ $staff->userable->specialization }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">الشهادات:</span>
                        <span class="text-white">{{ $staff->userable->certifications ?? 'لا يوجد' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">سنوات الخبرة:</span>
                        <span class="text-white">{{ $staff->userable->experience_years ?? 0 }} سنة</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">الراتب الشهري:</span>
                        <span class="text-green-400">${{ number_format($staff->userable->salary, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">ساعات العمل:</span>
                        <span class="text-white">{{ $staff->userable->work_start_time }} - {{ $staff->userable->work_end_time }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">فترة السماح:</span>
                        <span class="text-white">{{ $staff->userable->grace_period_minutes }} دقيقة</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">الخصم بالدقيقة:</span>
                        <span class="text-white">${{ number_format($staff->userable->deduction_per_minute, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <span class="text-gray-400">حالة التوظيف:</span>
                        <span class="text-white">{{ $staff->userable->employment_status == 'active' ? 'نشط' : 'غير نشط' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Records -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-white mb-4">سجل الحضور</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-white">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="text-right py-3 px-4">التاريخ</th>
                            <th class="text-right py-3 px-4">وقت الدخول</th>
                            <th class="text-right py-3 px-4">وقت الخروج</th>
                            <th class="text-right py-3 px-4">التأخير (دقائق)</th>
                            <th class="text-right py-3 px-4">الحالة</th>
                            <th class="text-right py-3 px-4">ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendance as $record)
                            <tr class="border-b border-gray-800">
                                <td class="py-3 px-4">{{ $record->date->format('Y-m-d') }}</td>
                                <td class="py-3 px-4">{{ $record->check_in_time ?? 'لم يسجل' }}</td>
                                <td class="py-3 px-4">{{ $record->check_out_time ?? 'لم يسجل' }}</td>
                                <td class="py-3 px-4">{{ $record->delay_minutes ?? 0 }}</td>
                                <td class="py-3 px-4">
                                    @if($record->status == 'present')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-500 bg-opacity-20 text-green-400">
                                            حاضر
                                        </span>
                                    @elseif($record->status == 'late')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-500 bg-opacity-20 text-yellow-400">
                                            متأخر
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-500 bg-opacity-20 text-red-400">
                                            غائب
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">{{ $record->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400">
                                    لا توجد سجلات حضور لهذا المدرب
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($attendance->hasPages())
                <div class="mt-4 flex justify-center">
                    {{ $attendance->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

                    <h6>Attendance History</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Delay (minutes)</th>
                                    <th>Status</th>
                                    <th>Deduction</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendance as $record)
                                    <tr>
                                        <td>{{ $record->date->format('M d, Y') }}</td>
                                        <td>{{ $record->check_in_time ? $record->check_in_time->format('h:i A') : 'N/A' }}</td>
                                        <td>{{ $record->check_out_time ? $record->check_out_time->format('h:i A') : 'N/A' }}</td>
                                        <td>{{ $record->delay_minutes }}</td>
                                        <td>
                                            <span class="badge badge-{{ $record->status == 'present' ? 'success' : ($record->status == 'late' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($record->status) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($staff->calculateDailyDeduction($record->delay_minutes), 2) }}</td>
                                        <td>{{ $record->notes ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $attendance->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
