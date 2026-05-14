<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة الموظف - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-morphism {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .glass-morphism-dark {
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
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #3b82f6;
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
        }

        .sidebar-link {
            color: rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            margin: 0.125rem 0;
            display: flex;
            align-items: center;
            width: 100%;
            text-decoration: none;
            white-space: nowrap;
            line-height: 1.5;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border-right: 3px solid #3b82f6;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.3);
        }

        .progress-bar {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 9999px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            height: 100%;
            border-radius: 9999px;
            transition: width 0.3s ease;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .badge-status {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .badge-warning {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 glass-morphism-dark p-6">
            <div class="flex items-center mb-8">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center ml-3">
                    <i class="fas fa-dumbbell text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white">Zeus Gym</h1>
                    <p class="text-gray-400 text-sm">لوحة الموظف</p>
                </div>
            </div>

            <!-- User Profile -->
            <div class="glass-morphism rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center ml-3">
                        <i class="fas fa-user-tie text-blue-400 text-xl"></i>
                    </div>
                    <div>
                        <p class="font-medium text-white">{{ $staff->name }}</p>
                        <p class="text-gray-400 text-sm">موظف</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1 flex flex-col">
                <div class="nav-item rounded-lg p-3 text-gray-300 cursor-pointer" onclick="showSection('overview')">
                    <i class="fas fa-home ml-2"></i>نظرة عامة
                </div>
                <div class="nav-item rounded-lg p-3 text-gray-300 cursor-pointer" onclick="showSection('profile')">
                    <i class="fas fa-user ml-2"></i>الملف الشخصي
                </div>
                <div class="nav-item rounded-lg p-3 text-gray-300 cursor-pointer" onclick="showSection('attendance')">
                    <i class="fas fa-clock ml-2"></i>الحضور والانصراف
                </div>
                <div class="nav-item rounded-lg p-3 text-gray-300 cursor-pointer" onclick="showSection('salary')">
                    <i class="fas fa-money-bill-wave ml-2"></i>الراتب والخصومات
                </div>
                <div class="nav-item rounded-lg p-3 text-gray-300 cursor-pointer" onclick="showSection('performance')">
                    <i class="fas fa-chart-line ml-2"></i>الأداء
                </div>
                <a href="{{ route('logout') }}" class="nav-item rounded-lg p-3 text-red-400 block">
                    <i class="fas fa-sign-out-alt ml-2"></i>تسجيل الخروج
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-6">
            <!-- Overview Section -->
            <section id="overview" class="content-section active">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">مرحباً، {{ $staff->name }}</h2>
                    <p class="text-gray-400">آخر تسجيل دخول: {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->format('Y-m-d H:i') : 'غير متوفر' }}</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-check text-green-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ $attendanceStats['this_month'] }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">أيام العمل هذا الشهر</p>
                        <div class="mt-2 progress-bar h-2">
                            <div class="progress-fill" style="width: {{ min($attendanceStats['this_month'] * 5, 100) }}%"></div>
                        </div>
                    </div>

                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-clock text-blue-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ number_format($attendanceStats['total_hours'], 1) }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">ساعات العمل هذا الشهر</p>
                        <div class="mt-2 progress-bar h-2">
                            <div class="progress-fill" style="width: {{ min($attendanceStats['total_hours'] * 2, 100) }}%"></div>
                        </div>
                    </div>

                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-yellow-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-percentage text-yellow-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ $attendanceStats['on_time_percentage'] }}%</span>
                        </div>
                        <p class="text-gray-400 text-sm">نسبة الحضور في الوقت</p>
                        <div class="mt-2 progress-bar h-2">
                            <div class="progress-fill" style="width: {{ $attendanceStats['on_time_percentage'] }}%"></div>
                        </div>
                    </div>

                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-purple-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ number_format($currentMonthSalary['net_salary'], 2) }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">صافي الراتب الشهري</p>
                        <div class="mt-2 progress-bar h-2">
                            <div class="progress-fill" style="width: 75%"></div>
                        </div>
                    </div>
                </div>

                <!-- Today's Status -->
                <div class="glass-morphism-dark rounded-xl p-6 mb-8">
                    <h3 class="text-xl font-semibold text-white mb-4">حالة اليوم</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($todayAttendance)
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">وقت الحضور</span>
                                    <span class="text-white font-medium">{{ $todayAttendance->check_in_time->format('H:i') }}</span>
                                </div>
                                @if($todayAttendance->check_out_time)
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-400">وقت الانصراف</span>
                                        <span class="text-white font-medium">{{ $todayAttendance->check_out_time->format('H:i') }}</span>
                                    </div>
                                @else
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-400">الحالة</span>
                                        <span class="badge-status px-3 py-1 rounded-full text-xs">لم يغادر بعد</span>
                                    </div>
                                @endif
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">التأخير</span>
                                    <span class="text-white font-medium {{ $todayAttendance->delay_minutes > 0 ? 'text-yellow-400' : 'text-green-400' }}">
                                        {{ $todayAttendance->delay_minutes }} دقيقة
                                    </span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">ساعات العمل</span>
                                    <span class="text-white font-medium">{{ $todayAttendance->work_hours ?? '0.0' }} ساعة</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">الخصومة</span>
                                    <span class="text-white font-medium {{ $todayAttendance->delay_deduction > 0 ? 'text-red-400' : 'text-green-400' }}">
                                        {{ number_format($todayAttendance->delay_deduction, 2) }} ج.م
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">الحالة</span>
                                    <span class="badge-{{ $todayAttendance->delay_minutes > 0 ? 'warning' : 'status' }} px-3 py-1 rounded-full text-xs">
                                        {{ $todayAttendance->delay_minutes > 0 ? 'متأخر' : 'حاضر' }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="col-span-2 text-center py-8">
                                <i class="fas fa-clock text-4xl text-gray-500 mb-4"></i>
                                <p class="text-gray-400">لم تسجل حضوراً اليوم</p>
                                <button onclick="checkIn()" class="btn-primary px-6 py-2 rounded-lg text-white mt-4">
                                    <i class="fas fa-sign-in-alt ml-2"></i>تسجيل الحضور
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Attendance -->
                <div class="glass-morphism-dark rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-white mb-4">سجل الحضور الأخير</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="text-right text-gray-400 border-b border-gray-700">
                                <tr>
                                    <th class="pb-3 text-sm">التاريخ</th>
                                    <th class="pb-3 text-sm">الحضور</th>
                                    <th class="pb-3 text-sm">الانصراف</th>
                                    <th class="pb-3 text-sm">ساعات</th>
                                    <th class="pb-3 text-sm">التأخير</th>
                                    <th class="pb-3 text-sm">الخصومة</th>
                                </tr>
                            </thead>
                            <tbody class="text-white">
                                @foreach($recentAttendance as $attendance)
                                    <tr class="border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30">
                                        <td class="py-3">{{ $attendance->date->format('Y-m-d') }}</td>
                                        <td class="py-3">{{ $attendance->check_in_time->format('H:i') }}</td>
                                        <td class="py-3">{{ $attendance->check_out_time?->format('H:i') ?? '-' }}</td>
                                        <td class="py-3">{{ $attendance->work_hours ?? '0.0' }}</td>
                                        <td class="py-3 {{ $attendance->delay_minutes > 0 ? 'text-yellow-400' : 'text-green-400' }}">
                                            {{ $attendance->delay_minutes }} دقيقة
                                        </td>
                                        <td class="py-3 {{ $attendance->delay_deduction > 0 ? 'text-red-400' : 'text-green-400' }}">
                                            {{ number_format($attendance->delay_deduction, 2) }} ج.م
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Profile Section -->
            <section id="profile" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الملف الشخصي</h2>
                    <p class="text-gray-400">معلوماتك الشخصية والمهنية</p>
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">الاسم الكامل</label>
                                <p class="text-white font-medium">{{ $staff->name }}</p>
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">رقم الموظف</label>
                                <p class="text-white font-medium">{{ $staff->employee_id }}</p>
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">رقم الهاتف</label>
                                <p class="text-white font-medium">{{ $staff->phone }}</p>
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">العنوان</label>
                                <p class="text-white font-medium">{{ $staff->address }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">تاريخ الميلاد</label>
                                <p class="text-white font-medium">{{ $staff->birth_date->format('Y-m-d') }}</p>
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">الجنس</label>
                                <p class="text-white font-medium">{{ $staff->gender === 'male' ? 'ذكر' : 'أنثى' }}</p>
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">حالة التوظيف</label>
                                <p class="text-white font-medium">
                                    <span class="badge-{{ $staff->employment_status === 'active' ? 'status' : 'danger' }} px-3 py-1 rounded-full text-xs">
                                        {{ $staff->employment_status === 'active' ? 'نشط' : 'غير نشط' }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-gray-400 text-sm mb-2">الراتب الأساسي</label>
                                <p class="text-white font-medium">{{ number_format($staff->salary, 2) }} ج.م</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Attendance Section -->
            <section id="attendance" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الحضور والانصراف</h2>
                    <p class="text-gray-400">سجل الحضور الكامل</p>
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-white">سجل الحضور الشهري</h3>
                        <div class="flex space-x-2 space-x-reverse">
                            <button onclick="exportAttendance()" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                                <i class="fas fa-download ml-2"></i>تصدير
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="text-right text-gray-400 border-b border-gray-700">
                                <tr>
                                    <th class="pb-3 text-sm">التاريخ</th>
                                    <th class="pb-3 text-sm">الحضور</th>
                                    <th class="pb-3 text-sm">الانصراف</th>
                                    <th class="pb-3 text-sm">ساعات العمل</th>
                                    <th class="pb-3 text-sm">التأخير</th>
                                    <th class="pb-3 text-sm">الخصومة</th>
                                    <th class="pb-3 text-sm">الحالة</th>
                                </tr>
                            </thead>
                            <tbody class="text-white">
                                @foreach($staff->attendance()->whereMonth('date', now()->month)->whereYear('date', now()->year)->orderBy('date')->get() as $attendance)
                                    <tr class="border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30">
                                        <td class="py-3">{{ $attendance->date->format('Y-m-d') }}</td>
                                        <td class="py-3">{{ $attendance->check_in_time->format('H:i') }}</td>
                                        <td class="py-3">{{ $attendance->check_out_time?->format('H:i') ?? '-' }}</td>
                                        <td class="py-3">{{ $attendance->work_hours ?? '0.0' }}</td>
                                        <td class="py-3 {{ $attendance->delay_minutes > 0 ? 'text-yellow-400' : 'text-green-400' }}">
                                            {{ $attendance->delay_minutes }} دقيقة
                                        </td>
                                        <td class="py-3 {{ $attendance->delay_deduction > 0 ? 'text-red-400' : 'text-green-400' }}">
                                            {{ number_format($attendance->delay_deduction, 2) }} ج.م
                                        </td>
                                        <td class="py-3">
                                            <span class="badge-{{ $attendance->delay_minutes > 0 ? 'warning' : 'status' }} px-3 py-1 rounded-full text-xs">
                                                {{ $attendance->delay_minutes > 0 ? 'متأخر' : 'حاضر' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Salary Section -->
            <section id="salary" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الراتب والخصومات</h2>
                    <p class="text-gray-400">تفاصيل الراتب والخصومات الشهرية</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Current Month Salary -->
                    <div class="glass-morphism-dark rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-4">الراتب الحالي</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">الراتب الأساسي</span>
                                <span class="text-white font-medium">{{ number_format($currentMonthSalary['base_salary'], 2) }} ج.م</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">الخصومات</span>
                                <span class="text-red-400 font-medium">{{ number_format($currentMonthSalary['deductions'], 2) }} ج.م</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">المكافآت</span>
                                <span class="text-green-400 font-medium">{{ number_format($currentMonthSalary['bonuses'], 2) }} ج.م</span>
                            </div>
                            <div class="border-t border-gray-700 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-white font-medium">الصافي</span>
                                    <span class="text-green-400 font-bold text-lg">{{ number_format($currentMonthSalary['net_salary'], 2) }} ج.م</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Year to Date Summary -->
                    <div class="glass-morphism-dark rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-4">ملخص السنة</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">إجمالي الراتب الأساسي</span>
                                <span class="text-white font-medium">{{ number_format($yearToDateSummary['total_base_salary'], 2) }} ج.م</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">إجمالي الخصومات</span>
                                <span class="text-red-400 font-medium">{{ number_format($yearToDateSummary['total_deductions'], 2) }} ج.م</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">إجمالي المكافآت</span>
                                <span class="text-green-400 font-medium">{{ number_format($yearToDateSummary['total_bonuses'], 2) }} ج.م</span>
                            </div>
                            <div class="border-t border-gray-700 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-white font-medium">الصافي الإجمالي</span>
                                    <span class="text-green-400 font-bold text-lg">{{ number_format($yearToDateSummary['total_net_salary'], 2) }} ج.م</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Salary History -->
                <div class="glass-morphism-dark rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-white mb-4">سجل الراتب</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="text-right text-gray-400 border-b border-gray-700">
                                <tr>
                                    <th class="pb-3 text-sm">الشهر</th>
                                    <th class="pb-3 text-sm">الراتب الأساسي</th>
                                    <th class="pb-3 text-sm">الخصومات</th>
                                    <th class="pb-3 text-sm">المكافآت</th>
                                    <th class="pb-3 text-sm">الصافي</th>
                                </tr>
                            </thead>
                            <tbody class="text-white">
                                @for($i = 0; $i < 6; $i++)
                                    @php
                                        $month = now()->subMonths($i);
                                        $monthSalary = $staff->getMonthlySalary($month->month, $month->year);
                                    @endphp
                                    <tr class="border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30">
                                        <td class="py-3">{{ $month->format('F Y') }}</td>
                                        <td class="py-3">{{ number_format($monthSalary['base_salary'], 2) }} ج.م</td>
                                        <td class="py-3 text-red-400">{{ number_format($monthSalary['deductions'], 2) }} ج.م</td>
                                        <td class="py-3 text-green-400">{{ number_format($monthSalary['bonuses'], 2) }} ج.م</td>
                                        <td class="py-3 text-green-400 font-medium">{{ number_format($monthSalary['net_salary'], 2) }} ج.م</td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Performance Section -->
            <section id="performance" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الأداء</h2>
                    <p class="text-gray-400">مؤشرات الأداء والإحصائيات</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Performance Metrics -->
                    <div class="glass-morphism-dark rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-4">مؤشرات الأداء</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-400">نسبة الحضور في الوقت</span>
                                    <span class="text-white font-medium">{{ $attendanceStats['on_time_percentage'] }}%</span>
                                </div>
                                <div class="progress-bar h-3">
                                    <div class="progress-fill" style="width: {{ $attendanceStats['on_time_percentage'] }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-400">متوسط ساعات العمل اليومية</span>
                                    <span class="text-white font-medium">{{ number_format($attendanceStats['total_hours'] / max($attendanceStats['this_month'], 1), 1) }} ساعة</span>
                                </div>
                                <div class="progress-bar h-3">
                                    <div class="progress-fill" style="width: {{ min(($attendanceStats['total_hours'] / max($attendanceStats['this_month'], 1)) * 10, 100) }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-400">أيام الحضور الكامل</span>
                                    <span class="text-white font-medium">{{ $staff->attendance()->whereYear('date', now()->year)->where('delay_minutes', 0)->count() }} يوم</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Breakdown -->
                    <div class="glass-morphism-dark rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-white mb-4">التحليل الشهري</h3>
                        <div class="space-y-3">
                            @for($i = 0; $i < 6; $i++)
                                @php
                                    $month = now()->subMonths($i);
                                    $monthAttendance = $staff->attendance()->whereMonth('date', $month->month)->whereYear('date', $month->year);
                                @endphp
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">{{ $month->format('F') }}</span>
                                    <span class="text-white font-medium">{{ $monthAttendance->count() }} يوم عمل</span>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Section navigation
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update navigation
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('text-blue-400');
                item.classList.add('text-gray-300');
            });
            
            event.target.classList.remove('text-gray-300');
            event.target.classList.add('text-blue-400');
        }

        // Check-in function
        function checkIn() {
            fetch('/staff/check-in', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم تسجيل الحضور بنجاح');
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

        // Export attendance function
        function exportAttendance() {
            window.open('/staff/attendance/export', '_blank');
        }

        // Auto-refresh dashboard stats every 5 minutes
        setInterval(() => {
            fetch('/staff/dashboard/stats')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update stats if needed
                        console.log('Stats updated');
                    }
                });
        }, 300000);
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

