@extends('layouts.app')

@section('title', 'Edit Trainer - ' . $staff->userable->name)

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
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white mb-2">تعديل بيانات المدرب - {{ $staff->userable->name }}</h2>
            <p class="text-gray-400">تحديث معلومات المدرب وبيانات العمل</p>
        </div>

        <form action="{{ route('staff.update', $staff) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Personal Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">المعلومات الشخصية</h3>
                    
                    <div>
                        <label for="name" class="block text-gray-300 text-sm font-medium mb-2">الاسم <span class="text-red-400">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $staff->userable->name) }}" required
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-gray-300 text-sm font-medium mb-2">البريد الإلكتروني <span class="text-red-400">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $staff->email) }}" required
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-gray-300 text-sm font-medium mb-2">الهاتف</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $staff->userable->phone) }}"
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="birth_date" class="block text-gray-300 text-sm font-medium mb-2">تاريخ الميلاد</label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $staff->userable->birth_date ? $staff->userable->birth_date->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('birth_date') border-red-500 @enderror">
                        @error('birth_date')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="block text-gray-300 text-sm font-medium mb-2">الجنس</label>
                        <select id="gender" name="gender" 
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('gender') border-red-500 @enderror">
                            <option value="">اختر الجنس</option>
                            <option value="male" {{ old('gender', $staff->userable->gender) == 'male' ? 'selected' : '' }}>ذكر</option>
                            <option value="female" {{ old('gender', $staff->userable->gender) == 'female' ? 'selected' : '' }}>أنثى</option>
                            <option value="other" {{ old('gender', $staff->userable->gender) == 'other' ? 'selected' : '' }}>أخرى</option>
                        </select>
                        @error('gender')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="block text-gray-300 text-sm font-medium mb-2">العنوان</label>
                        <textarea id="address" name="address" rows="3"
                                  class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('address') border-red-500 @enderror">{{ old('address', $staff->userable->address) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Trainer Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">معلومات المدرب</h3>
                    
                    <div>
                        <label for="bio" class="block text-gray-300 text-sm font-medium mb-2">نبذة شخصية</label>
                        <textarea id="bio" name="bio" rows="3"
                                  class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('bio') border-red-500 @enderror">{{ old('bio', $staff->userable->bio) }}</textarea>
                        @error('bio')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="specialization" class="block text-gray-300 text-sm font-medium mb-2">التخصص <span class="text-red-400">*</span></label>
                        <input type="text" id="specialization" name="specialization" value="{{ old('specialization', $staff->userable->specialization) }}" required
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('specialization') border-red-500 @enderror">
                        @error('specialization')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="certifications" class="block text-gray-300 text-sm font-medium mb-2">الشهادات</label>
                        <textarea id="certifications" name="certifications" rows="2"
                                  class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('certifications') border-red-500 @enderror">{{ old('certifications', $staff->userable->certifications) }}</textarea>
                        @error('certifications')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="experience_years" class="block text-gray-300 text-sm font-medium mb-2">سنوات الخبرة</label>
                        <input type="number" id="experience_years" name="experience_years" value="{{ old('experience_years', $staff->userable->experience_years) }}" min="0" max="50"
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('experience_years') border-red-500 @enderror">
                        @error('experience_years')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Work Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">معلومات العمل</h3>
                    
                    <div>
                        <label for="salary" class="block text-gray-300 text-sm font-medium mb-2">الراتب الشهري ($) <span class="text-red-400">*</span></label>
                        <input type="number" step="0.01" min="0" id="salary" name="salary" value="{{ old('salary', $staff->userable->salary) }}" required
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('salary') border-red-500 @enderror">
                        @error('salary')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="work_start_time" class="block text-gray-300 text-sm font-medium mb-2">وقت بدء العمل <span class="text-red-400">*</span></label>
                            <input type="time" id="work_start_time" name="work_start_time" value="{{ old('work_start_time', $staff->userable->work_start_time) }}" required
                                   class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('work_start_time') border-red-500 @enderror">
                            @error('work_start_time')
                                <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="work_end_time" class="block text-gray-300 text-sm font-medium mb-2">وقت انتهاء العمل <span class="text-red-400">*</span></label>
                            <input type="time" id="work_end_time" name="work_end_time" value="{{ old('work_end_time', $staff->userable->work_end_time) }}" required
                                   class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('work_end_time') border-red-500 @enderror">
                            @error('work_end_time')
                                <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="grace_period_minutes" class="block text-gray-300 text-sm font-medium mb-2">فترة السماح (دقائق) <span class="text-red-400">*</span></label>
                        <input type="number" min="0" max="60" id="grace_period_minutes" name="grace_period_minutes" value="{{ old('grace_period_minutes', $staff->userable->grace_period_minutes) }}" required
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('grace_period_minutes') border-red-500 @enderror">
                        @error('grace_period_minutes')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-gray-400 text-sm">الدقائق المسموح بها قبل اعتبار المدرب متأخراً</p>
                    </div>

                    <div>
                        <label for="deduction_per_minute" class="block text-gray-300 text-sm font-medium mb-2">الخصم لكل دقيقة ($) <span class="text-red-400">*</span></label>
                        <input type="number" step="0.01" min="0" id="deduction_per_minute" name="deduction_per_minute" value="{{ old('deduction_per_minute', $staff->userable->deduction_per_minute) }}" required
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('deduction_per_minute') border-red-500 @enderror">
                        @error('deduction_per_minute')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-gray-400 text-sm">المبلغ المخصوم من كل دقيقة تأخير</p>
                    </div>

                    <div>
                        <label for="account_status" class="block text-gray-300 text-sm font-medium mb-2">حالة الحساب <span class="text-red-400">*</span></label>
                        <select id="account_status" name="account_status" required
                                class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-600 text-white focus:border-blue-500 focus:outline-none transition-colors @error('account_status') border-red-500 @enderror">
                            <option value="active" {{ old('account_status', $staff->userable->employment_status) == 'active' ? 'selected' : '' }}>نشط</option>
                            <option value="inactive" {{ old('account_status', $staff->userable->employment_status) == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                            <option value="suspended" {{ old('account_status', $staff->userable->employment_status) == 'suspended' ? 'selected' : '' }}>موقوف</option>
                        </select>
                        @error('account_status')
                            <p class="mt-1 text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-700">
                <a href="{{ route('staff.index') }}" class="text-gray-400 hover:text-gray-300 transition-colors">
                    <i class="fas fa-times ml-2"></i>إلغاء
                </a>
                <button type="submit" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                    <i class="fas fa-save ml-2"></i>تحديث بيانات المدرب
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
