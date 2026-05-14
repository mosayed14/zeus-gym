<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة التحكم الشاملة - Zeus Gym</title>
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
            background: linear-gradient(135deg, #3b82f6, #1e40af, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
        }
        
        .control-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .control-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
        }
        
        .nav-item {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .nav-item:hover {
            background: rgba(59, 130, 246, 0.1);
            border-right: 3px solid #3b82f6;
        }
        
        .nav-item.active {
            background: rgba(59, 130, 246, 0.1);
            border-right: 3px solid #3b82f6;
        }
        
        .content-section {
            display: none;
        }
        
        .content-section.active {
            display: block;
        }
        
        .form-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
        }
        
        .editor-toolbar {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: none;
            border-radius: 0.5rem 0.5rem 0 0;
        }
        
        .editor-content {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0 0 0.5rem 0.5rem;
            min-height: 300px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="glass-morphism-dark px-3 py-3 sm:px-4 sm:py-4 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i class="fas fa-dumbbell text-blue-500 text-xl sm:text-2xl"></i>
                <h1 class="text-lg sm:text-2xl font-bold gradient-text">Zeus Gym</h1>
            </div>
            <div class="flex items-center gap-3 sm:gap-6">
                <button id="sidebarToggle" class="lg:hidden text-gray-300 hover:text-white text-lg" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <!-- Language Switcher -->
                <a href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="text-gray-300 hover:text-blue-400 transition-colors text-sm" title="{{ __('Language') }}">
                    <i class="fas fa-globe"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}</span>
                </a>
                <span class="text-xs sm:text-base text-gray-300 hidden sm:inline">{{ __('Welcome') }}، {{ auth()->user()->name }}</span>
                <a href="{{ url('/account') }}" class="text-gray-300 hover:text-blue-400 transition-colors text-sm sm:text-base">
                    <i class="fas fa-arrow-left ml-1 sm:ml-2"></i><span class="hidden xs:inline">{{ __('Back') }}</span>
                </a>
                <button onclick="logout()" class="text-gray-300 hover:text-red-400 transition-colors text-sm">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex relative">
        <!-- Mobile overlay -->
        <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" onclick="toggleSidebar()"></div>
        <!-- Sidebar Navigation -->
        <aside id="adminSidebar" class="glass-morphism-dark w-72 min-h-screen p-3 sm:p-4 fixed lg:relative z-50 -right-full lg:right-0 transition-all duration-300 overflow-y-auto" style="top: 56px; max-height: calc(100vh - 56px);">
            <div class="space-y-4">
                <h3 class="text-xl font-semibold text-white mb-4">{{ __('Control Panel') }}</h3>
                
                <!-- Navigation Items -->
                <div class="space-y-2">
                    <div class="nav-item rounded-lg p-3 text-gray-300 active" onclick="showSection('dashboard')">
                        <i class="fas fa-tachometer-alt ml-2"></i>{{ __('Dashboard') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('home-content')">
                        <i class="fas fa-home ml-2"></i>{{ __('Home') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.subscription-plans') }}'">
                        <i class="fas fa-crown ml-2"></i>{{ __('Subscriptions') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.members') }}'">
                        <i class="fas fa-users ml-2"></i>{{ __('Members') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('staff.index') }}'">
                        <i class="fas fa-user-tie ml-2"></i>{{ __('Staff') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('staff.attendance-dashboard') }}'">
                        <i class="fas fa-clock ml-2"></i>{{ __('Live Attendance') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.support-chats.index') }}'">
                        <i class="fas fa-headset ml-2"></i>{{ __('Support') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.ai-responses.index') }}'">
                        <i class="fas fa-robot ml-2"></i>{{ __('AI Responses') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.user-approvals') }}'">
                        <i class="fas fa-user-check ml-2"></i>{{ __('Approvals') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.expenses.index') }}'">
                        <i class="fas fa-receipt ml-2"></i>{{ __('Expenses') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.profits.index') }}'">
                        <i class="fas fa-chart-line ml-2"></i>{{ __('Profit') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="window.location.href='{{ route('admin.subscriber-payments') }}'">
                        <i class="fas fa-credit-card ml-2"></i>{{ __('Subscriber Payments') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('users')">
                        <i class="fas fa-users ml-2"></i>{{ __('Users') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('classes')">
                        <i class="fas fa-dumbbell ml-2"></i>{{ __('Classes') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('payments')">
                        <i class="fas fa-credit-card ml-2"></i>{{ __('Payments') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('settings')">
                        <i class="fas fa-cog ml-2"></i>{{ __('Settings') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('notifications')">
                        <i class="fas fa-bell ml-2"></i>{{ __('Notifications') }}
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('reports')">
                        <i class="fas fa-chart-bar ml-2"></i>{{ __('Reports') }}
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-3 sm:p-6 min-w-0">
            <!-- Dashboard Section -->
            <section id="dashboard" class="content-section active">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">{{ __('System Overview') }}</h2>
                    <p class="text-gray-400">{{ __('Live Attendance') }}</p>
                </div>

                <!-- Quick Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="control-card glass-morphism-dark rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">إجمالي الأعضاء</h3>
                            <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['total_members']) }}</div>
                        <div class="text-sm text-gray-400">{{ __('Members') }}</div>
                        <div class="mt-2 text-xs text-green-400">{{ $stats['active_members'] }} {{ __('Active') }}</div>
                    </div>

                    <div class="control-card glass-morphism-dark rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">{{ __('Total Staff') }}</h3>
                            <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-tie text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-purple-400">{{ number_format($stats['total_staff']) }}</div>
                        <div class="text-sm text-gray-400">{{ __('Staff') }}</div>
                        <div class="mt-2 text-xs text-green-400">{{ $stats['active_staff'] }} {{ __('Active') }}</div>
                    </div>

                    <div class="control-card glass-morphism-dark rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">{{ __("Today's Attendance") }}</h3>
                            <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-calendar-check text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-green-400">{{ $stats['members_today'] + $stats['staff_today'] }}</div>
                        <div class="text-sm text-gray-400">{{ __("Today's Attendance") }}</div>
                        <div class="mt-2 text-xs text-gray-400">{{ $stats['members_today'] }} {{ __('Members') }} + {{ $stats['staff_today'] }} {{ __('Staff') }}</div>
                    </div>

                    <div class="control-card glass-morphism-dark rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">{{ __('Late Employees') }}</h3>
                            <div class="w-12 h-12 bg-yellow-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-clock text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-yellow-400">{{ $stats['late_today'] }}</div>
                        <div class="text-sm text-gray-400">{{ __('Late Employees') }}</div>
                        <div class="mt-2 text-xs text-red-400">{{ number_format($stats['total_deductions_today'], 2) }} {{ __('Deductions') }}</div>
                    </div>
                </div>

                <!-- Live Attendance Monitoring -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Live Member Attendance -->
                    <div class="glass-morphism-dark rounded-xl p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-semibold text-white flex items-center">
                                <span class="w-2 h-2 bg-green-400 rounded-full ml-2 animate-pulse"></span>
                                {{ __('Live Attendance') }} - {{ __('Members') }}
                            </h3>
                            <span class="px-3 py-1 rounded-full text-xs bg-green-500 bg-opacity-20 text-green-400">
                                {{ count($liveMemberAttendance) }} {{ __('Active') }}
                            </span>
                        </div>
                        <div class="space-y-3 max-h-96 overflow-y-auto">
                            @forelse($liveMemberAttendance as $member)
                                <div class="bg-gray-800 bg-opacity-50 rounded-lg p-3 flex justify-between items-center">
                                    <div>
                                        <p class="text-white font-medium">{{ $member['user_name'] }}</p>
                                        <p class="text-gray-400 text-sm">حضور: {{ $member['check_in_time'] }}</p>
                                    </div>
                                    <div class="text-left">
                                        <span class="px-2 py-1 rounded-full text-xs {{ $member['subscription_status'] === 'نشط' || $member['subscription_status'] === 'active' ? 'bg-green-500 bg-opacity-20 text-green-400' : 'bg-yellow-500 bg-opacity-20 text-yellow-400' }}">
                                            {{ $member['subscription_status'] }}
                                        </span>
                                        <p class="text-gray-400 text-xs mt-1">{{ $member['duration'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-users text-3xl mb-3"></i>
                                    <p>لا يوجد أعضاء حالياً</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Live Staff Attendance -->
                    <div class="glass-morphism-dark rounded-xl p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-semibold text-white flex items-center">
                                <span class="w-2 h-2 bg-green-400 rounded-full ml-2 animate-pulse"></span>
                                {{ __('Live Attendance') }} - {{ __('Staff') }}
                            </h3>
                            <span class="px-3 py-1 rounded-full text-xs bg-blue-500 bg-opacity-20 text-blue-400">
                                {{ count($liveStaffAttendance) }} {{ __('Active') }}
                            </span>
                        </div>
                        <div class="space-y-3 max-h-96 overflow-y-auto">
                            @forelse($liveStaffAttendance as $staff)
                                <div class="bg-gray-800 bg-opacity-50 rounded-lg p-3 flex justify-between items-center">
                                    <div>
                                        <p class="text-white font-medium">{{ $staff['user_name'] }}</p>
                                        <p class="text-gray-400 text-sm">حضور: {{ $staff['check_in_time'] }}</p>
                                    </div>
                                    <div class="text-left">
                                        @if($staff['delay_minutes'] > 0)
                                            <span class="px-2 py-1 rounded-full text-xs bg-yellow-500 bg-opacity-20 text-yellow-400">
                                                متأخر {{ $staff['delay_minutes'] }} دقيقة
                                            </span>
                                        @else
                                            <span class="px-2 py-1 rounded-full text-xs bg-green-500 bg-opacity-20 text-green-400">
                                                في الوقت
                                            </span>
                                        @endif
                                        <p class="text-gray-400 text-xs mt-1">{{ $staff['duration'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-user-tie text-3xl mb-3"></i>
                                    <p>لا يوجد موظفين حالياً</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Late Employees Report -->
                <div class="glass-morphism-dark rounded-xl p-6 mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-white">
                            <i class="fas fa-exclamation-triangle text-yellow-400 ml-2"></i>
                            {{ __('Late Employees') }}
                        </h3>
                        <button onclick="refreshLateEmployees()" class="btn-primary px-3 py-1.5 rounded-lg text-white text-sm">
                            <i class="fas fa-sync ml-2"></i>{{ __('Refresh') }}
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="text-right text-gray-400 border-b border-gray-700">
                                <tr>
                                    <th class="pb-3 text-sm">الموظف</th>
                                    <th class="pb-3 text-sm">رقم الموظف</th>
                                    <th class="pb-3 text-sm">الهاتف</th>
                                    <th class="pb-3 text-sm">الوقت المحدد</th>
                                    <th class="pb-3 text-sm">وقت الحضور</th>
                                    <th class="pb-3 text-sm">التأخير</th>
                                    <th class="pb-3 text-sm">الخصومة</th>
                                </tr>
                            </thead>
                            <tbody class="text-white">
                                @forelse($lateEmployees as $employee)
                                    <tr class="border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30">
                                        <td class="py-3 font-medium">{{ $employee['user_name'] }}</td>
                                        <td class="py-3">{{ $employee['employee_id'] }}</td>
                                        <td class="py-3">{{ $employee['phone'] }}</td>
                                        <td class="py-3">{{ $employee['scheduled_start'] }}</td>
                                        <td class="py-3 text-yellow-400">{{ $employee['check_in_time'] }}</td>
                                        <td class="py-3 text-yellow-400 font-medium">{{ $employee['delay_minutes'] }} دقيقة</td>
                                        <td class="py-3 text-red-400 font-medium">{{ number_format($employee['deduction_amount'], 2) }} ج.م</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-8 text-gray-500">
                                            <i class="fas fa-check-circle text-3xl mb-3 text-green-400"></i>
                                            <p>لا يوجد موظفين متأخرين اليوم</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="glass-morphism-dark rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-white mb-4">
                        <i class="fas fa-history text-blue-400 ml-2"></i>
                        الأنشطة الحديثة
                    </h3>
                    <div class="space-y-3 max-h-64 overflow-y-auto">
                        @forelse($recentActivities as $activity)
                            <div class="flex items-center justify-between bg-gray-800 bg-opacity-50 rounded-lg p-3">
                                <div class="flex items-center">
                                    <i class="{{ $activity['icon'] }} {{ $activity['color'] ?? 'text-gray-400' }} ml-3"></i>
                                    <div>
                                        <p class="text-white text-sm">{{ $activity['description'] ?? $activity['title'] }}</p>
                                        <p class="text-gray-400 text-xs">{{ $activity['time'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-history text-3xl mb-3"></i>
                                <p>لا توجد أنشطة حديثة</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <!-- Home Content Section -->
            <section id="home-content" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">محتوى الصفحة الرئيسية</h2>
                    <p class="text-gray-400">تعديل محتوى الصفحة الرئيسية والعرض</p>
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    <form class="space-y-6">
                        <!-- Hero Section -->
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-4">القسم الرئيسي</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">العنوان الرئيسي</label>
                                    <input type="text" name="hero_title" value="ZEUS GYM" class="form-input w-full px-4 py-3 rounded-lg text-white">
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">الوصف</label>
                                    <textarea name="hero_description" rows="3" class="form-input w-full px-4 py-3 rounded-lg text-white">Zeus Gym</textarea>
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">النقاط</label>
                                    <div class="space-y-2">
                                        <div class="flex items-center">
                                            <input type="text" value="🏋️‍♂️ نظام إدارة متكامل للأندية الرياضية" class="form-input flex-1 px-4 py-2 rounded-lg text-white ml-2">
                                            <button type="button" class="text-red-400 hover:text-red-300">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="flex items-center">
                                            <input type="text" value="💪 ميزات متقدمة وتحليلات شاملة" class="form-input flex-1 px-4 py-2 rounded-lg text-white ml-2">
                                            <button type="button" class="text-red-400 hover:text-red-300">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="flex items-center">
                                            <input type="text" value="📱 جاهز للتطبيقات الهاتفية" class="form-input flex-1 px-4 py-2 rounded-lg text-white ml-2">
                                            <button type="button" class="text-red-400 hover:text-red-300">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-plus ml-2"></i>إضافة نقطة
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Features Section -->
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-4">المميزات</h3>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="glass-morphism-dark rounded-lg p-4">
                                        <input type="text" value="إدارة الأعضاء" class="form-input w-full px-3 py-2 rounded-lg text-white mb-2">
                                        <textarea rows="2" class="form-input w-full px-3 py-2 rounded-lg text-white">تسجيل الأعضاء الكامل، سير عمل الموافقة، وإدارة الملفات الشخصية</textarea>
                                    </div>
                                    <div class="glass-morphism-dark rounded-lg p-4">
                                        <input type="text" value="نظام الدفع" class="form-input w-full px-3 py-2 rounded-lg text-white mb-2">
                                        <textarea rows="2" class="form-input w-full px-3 py-2 rounded-lg text-white">معالجة دفع آمنة مع التحقق من لقطة الشاشة</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Content -->
                        <div>
                            <h3 class="text-xl font-semibold text-white mb-4">تذييل الصفحة</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">عنوان النظام</label>
                                    <textarea name="footer_text" rows="2" class="form-input w-full px-4 py-3 rounded-lg text-white">🚀 Zeus Gym Management System v1.0
مبني مع Laravel 12.x • MySQL • بنية API-First</textarea>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                            <i class="fas fa-save ml-2"></i>حفظ التغييرات
                        </button>
                    </form>
                </div>
            </section>

            <!-- Pricing Plans Section -->
            <section id="pricing-plans" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">خطط الأسعار</h2>
                    <p class="text-gray-400">إدارة وتعديل خطط الاشتراكات والأسعار</p>
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="mb-6 flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-white">الخطط الحالية</h3>
                        <button class="btn-success px-4 py-2 rounded-lg text-white">
                            <i class="fas fa-plus ml-2"></i>إضافة خطة جديدة
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Basic Plan -->
                        <div class="glass-morphism-dark rounded-xl p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-semibold text-white">خطة أساسية</h4>
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">السعر</label>
                                    <input type="number" value="500" class="form-input w-full px-3 py-2 rounded-lg text-white">
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">المدة</label>
                                    <select class="form-input w-full px-3 py-2 rounded-lg text-white">
                                        <option value="monthly">شهري</option>
                                        <option value="yearly">سنوي</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">عدد الجلسات</label>
                                    <input type="number" value="10" class="form-input w-full px-3 py-2 rounded-lg text-white">
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">المميزات</label>
                                    <textarea rows="3" class="form-input w-full px-3 py-2 rounded-lg text-white">10 جلسات شهرياً
وصول إلى جميع المعدات
دعم فني</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Plan -->
                        <div class="glass-morphism-dark rounded-xl p-6 border border-blue-500">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-semibold text-white">خطة متقدمة</h4>
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">السعر</label>
                                    <input type="number" value="800" class="form-input w-full px-3 py-2 rounded-lg text-white">
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">المدة</label>
                                    <select class="form-input w-full px-3 py-2 rounded-lg text-white">
                                        <option value="monthly">شهري</option>
                                        <option value="yearly">سنوي</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">عدد الجلسات</label>
                                    <input type="number" value="20" class="form-input w-full px-3 py-2 rounded-lg text-white">
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">المميزات</label>
                                    <textarea rows="3" class="form-input w-full px-3 py-2 rounded-lg text-white">20 جلسة شهرياً + فصول مجانية
مدرب شخصي
خطط غذائية
دعم على مدار الساعة</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- VIP Plan -->
                        <div class="glass-morphism-dark rounded-xl p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-semibold text-white">خطة VIP</h4>
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">السعر</label>
                                    <input type="number" value="1500" class="form-input w-full px-3 py-2 rounded-lg text-white">
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">المدة</label>
                                    <select class="form-input w-full px-3 py-2 rounded-lg text-white">
                                        <option value="monthly">شهري</option>
                                        <option value="yearly">سنوي</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">عدد الجلسات</label>
                                    <input type="number" value="999" class="form-input w-full px-3 py-2 rounded-lg text-white">
                                </div>
                                <div>
                                    <label class="block text-gray-400 text-sm mb-1">المميزات</label>
                                    <textarea rows="3" class="form-input w-full px-3 py-2 rounded-lg text-white">غير محدود + جميع الخدمات
غرفة خاصة
مدرب شخصي متخصص
خطط غذائية مخصصة
دعم VIP على مدار الساعة</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Users Section -->
            <section id="users" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">إدارة المستخدمين</h2>
                    <p class="text-gray-400">إدارة جميع حسابات المستخدمين في النظام</p>
                </div>
                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['total_users']) }}</div>
                            <p class="text-gray-400">إجمالي المستخدمين</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-400">{{ number_format($stats['active_members']) }}</div>
                            <p class="text-gray-400">نشط</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-400">{{ number_format($stats['pending_members']) }}</div>
                            <p class="text-gray-400">في انتظار</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-red-400">{{ number_format($stats['suspended_members']) }}</div>
                            <p class="text-gray-400">معلق</p>
                        </div>
                    </div>
                    <div class="text-center text-gray-400 py-8">
                        <i class="fas fa-users text-6xl mb-4"></i>
                        <p>قائمة المستخدمين ستظهر هنا</p>
                    </div>
                </div>
            </section>

            <!-- Classes Section -->
            <section id="classes" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">إدارة الفصول</h2>
                    <p class="text-gray-400">إدارة الفصول التدريبية والجداول الزمنية</p>
                </div>
                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-400">{{ number_format($stats['active_classes']) }}</div>
                            <p class="text-gray-400">فصول نشطة</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['active_staff']) }}</div>
                            <p class="text-gray-400">مدربين</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-400">{{ number_format($stats['members_today']) }}</div>
                            <p class="text-gray-400">حجوزات اليوم</p>
                        </div>
                    </div>
                    <div class="text-center text-gray-400 py-8">
                        <i class="fas fa-dumbbell text-6xl mb-4"></i>
                        <p>قائمة الفصول ستظهر هنا</p>
                    </div>
                </div>
            </section>

            <!-- Payments Section -->
            <section id="payments" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">إدارة المدفوعات</h2>
                    <p class="text-gray-400">مراجعة وإدارة جميع المعاملات المالية</p>
                </div>
                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-400">{{ number_format($stats['pending_payments']) }}</div>
                            <p class="text-gray-400">في انتظار</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-400">—</div>
                            <p class="text-gray-400">موافق عليه</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-red-400">—</div>
                            <p class="text-gray-400">مرفوض</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['daily_revenue']) }} ج.م</div>
                            <p class="text-gray-400">إجمالي اليوم</p>
                        </div>
                    </div>
                    <div class="text-center text-gray-400 py-8">
                        <i class="fas fa-credit-card text-6xl mb-4"></i>
                        <p>قائمة المدفوعات ستظهر هنا</p>
                    </div>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">إعدادات النظام</h2>
                    <p class="text-gray-400">تكوين وإعدادات النظام الأساسية</p>
                </div>
                <div class="glass-morphism-dark rounded-xl p-6">
                    <!-- General Settings -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-white mb-4">إعدادات عامة</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">اسم النادي</label>
                                <input type="text" id="gymName" value="Zeus Gym" class="form-input w-full px-4 py-3 rounded-lg text-white">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">البريد الإلكتروني</label>
                                <input type="email" id="gymEmail" value="info@zeusgym.com" class="form-input w-full px-4 py-3 rounded-lg text-white">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">رقم الهاتف</label>
                                <input type="tel" id="gymPhone" value="01234567890" class="form-input w-full px-4 py-3 rounded-lg text-white">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">طريقة الدفع الافتراضية</label>
                                <select id="defaultPayment" class="form-input w-full px-4 py-3 rounded-lg text-white">
                                    <option value="bank_transfer">تحويل بنكي</option>
                                    <option value="instapay">انستا باي</option>
                                    <option value="vodafone_cash">فودافون كاش</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Theme Settings -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-white mb-4">إعدادات المظهر</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">اللون الأساسي</label>
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <input type="color" id="primaryColor" value="#3b82f6" class="h-10 w-20 rounded cursor-pointer">
                                    <input type="text" id="primaryColorText" value="#3b82f6" class="form-input flex-1 px-3 py-2 rounded-lg text-white">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">اللون الثانوي</label>
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <input type="color" id="secondaryColor" value="#10b981" class="h-10 w-20 rounded cursor-pointer">
                                    <input type="text" id="secondaryColorText" value="#10b981" class="form-input flex-1 px-3 py-2 rounded-lg text-white">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">لون الخلفية</label>
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <input type="color" id="backgroundColor" value="#0f172a" class="h-10 w-20 rounded cursor-pointer">
                                    <input type="text" id="backgroundColorText" value="#0f172a" class="form-input flex-1 px-3 py-2 rounded-lg text-white">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">الخلفية الديناميكية</label>
                                <select id="backgroundType" class="form-input w-full px-4 py-3 rounded-lg text-white">
                                    <option value="gradient">تدرج لوني</option>
                                    <option value="image">صورة</option>
                                    <option value="pattern">نمط</option>
                                    <option value="solid">لون ثابت</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Background Preview -->
                        <div class="mt-6">
                            <label class="block text-gray-300 text-sm font-medium mb-2">معاينة الخلفية</label>
                            <div id="backgroundPreview" class="h-32 rounded-lg border-2 border-gray-600" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                                <div class="h-full flex items-center justify-center text-white">
                                    <span>معاينة الخلفية</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Announcement Settings -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-white mb-4">إعدادات الإعلانات</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">تفعيل الإعلانات</label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" id="enableAnnouncements" class="ml-2" checked>
                                    <span class="text-gray-300">عرض الإعلانات للمستخدمين</span>
                                </label>
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">عنوان الإعلان</label>
                                <input type="text" id="announcementTitle" placeholder="أدخل عنوان الإعلان" class="form-input w-full px-4 py-3 rounded-lg text-white">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">نص الإعلان</label>
                                <textarea id="announcementText" rows="3" placeholder="أدخل نص الإعلان" class="form-input w-full px-4 py-3 rounded-lg text-white"></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">نوع الإعلان</label>
                                    <select id="announcementType" class="form-input w-full px-4 py-3 rounded-lg text-white">
                                        <option value="info">معلومات</option>
                                        <option value="warning">تحذير</option>
                                        <option value="success">نجاح</option>
                                        <option value="error">خطأ</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">مدة العرض</label>
                                    <select id="announcementDuration" class="form-input w-full px-4 py-3 rounded-lg text-white">
                                        <option value="1">ساعة</option>
                                        <option value="6">6 ساعات</option>
                                        <option value="24">24 ساعة</option>
                                        <option value="168">أسبوع</option>
                                        <option value="720">شهر</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">حالة الإعلان</label>
                                    <select id="announcementStatus" class="form-input w-full px-4 py-3 rounded-lg text-white">
                                        <option value="draft">مسودة</option>
                                        <option value="active">نشط</option>
                                        <option value="scheduled">مجدول</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">وقت البدء (للإعلانات المجدولة)</label>
                                <input type="datetime-local" id="announcementStartTime" class="form-input w-full px-4 py-3 rounded-lg text-white">
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="mt-6">
                        <button onclick="saveSystemSettings()" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                            <i class="fas fa-save ml-2"></i>حفظ الإعدادات
                        </button>
                    </div>
                </div>
            </section>

            <!-- Notifications Section -->
            <section id="notifications" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الإشعارات</h2>
                    <p class="text-gray-400">إدارة إشعارات النظام والمستخدمين</p>
                </div>
                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['pending_members']) }}</div>
                            <p class="text-gray-400">مستخدمون في انتظار الموافقة</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-400">{{ number_format($stats['pending_payments']) }}</div>
                            <p class="text-gray-400">مدفوعات في انتظار المراجعة</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-400">{{ number_format($stats['attendance_rate'], 1) }}%</div>
                            <p class="text-gray-400">معدل الحضور هذا الشهر</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        @if($stats['pending_members'] > 0)
                        <div class="flex items-center p-3 bg-gray-800 bg-opacity-30 rounded-lg">
                            <div class="w-2 h-2 bg-blue-500 rounded-full ml-3"></div>
                            <div class="flex-1">
                                <p class="text-white">{{ $stats['pending_members'] }} مستخدم جديد في انتظار الموافقة</p>
                            </div>
                        </div>
                        @endif
                        @if($stats['pending_payments'] > 0)
                        <div class="flex items-center p-3 bg-gray-800 bg-opacity-30 rounded-lg">
                            <div class="w-2 h-2 bg-green-500 rounded-full ml-3"></div>
                            <div class="flex-1">
                                <p class="text-white">{{ $stats['pending_payments'] }} مدفوعة في انتظار المراجعة</p>
                            </div>
                        </div>
                        @endif
                        @if($stats['active_classes'] > 0)
                        <div class="flex items-center p-3 bg-gray-800 bg-opacity-30 rounded-lg">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full ml-3"></div>
                            <div class="flex-1">
                                <p class="text-white">{{ $stats['active_classes'] }} فصل نشط اليوم</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </section>

            <!-- Reports Section -->
            <section id="reports" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">التقارير والإحصائيات</h2>
                    <p class="text-gray-400">عرض وتحليل بيانات النظام</p>
                </div>
                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-400">{{ number_format($stats['monthly_revenue']) }} ج.م</div>
                            <p class="text-gray-400">إيرادات هذا الشهر</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['active_members']) }}</div>
                            <p class="text-gray-400">أعضاء نشطين</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-400">{{ number_format($stats['attendance_rate'], 1) }}%</div>
                            <p class="text-gray-400">معدل الحضور</p>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-400">{{ number_format($stats['satisfaction_rating'], 1) }}</div>
                            <p class="text-gray-400">تقييم الرضا</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="glass-morphism-dark rounded-xl p-6">
                            <h3 class="text-xl font-semibold text-white mb-4">نمو الأعضاء</h3>
                            <div class="h-64">
                                <canvas id="growthChart"></canvas>
                            </div>
                        </div>
                        <div class="glass-morphism-dark rounded-xl p-6">
                            <h3 class="text-xl font-semibold text-white mb-4">الإيرادات</h3>
                            <div class="h-64">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Show/hide sections
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Remove active class from all nav items
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Add active class to clicked nav item
            event.currentTarget.classList.add('active');
        }

        // Theme color synchronization
        document.getElementById('primaryColor').addEventListener('input', function(e) {
            document.getElementById('primaryColorText').value = e.target.value;
            updateColorPreview();
        });

        document.getElementById('primaryColorText').addEventListener('input', function(e) {
            document.getElementById('primaryColor').value = e.target.value;
            updateColorPreview();
        });

        document.getElementById('secondaryColor').addEventListener('input', function(e) {
            document.getElementById('secondaryColorText').value = e.target.value;
            updateColorPreview();
        });

        document.getElementById('secondaryColorText').addEventListener('input', function(e) {
            document.getElementById('secondaryColor').value = e.target.value;
            updateColorPreview();
        });

        document.getElementById('backgroundColor').addEventListener('input', function(e) {
            document.getElementById('backgroundColorText').value = e.target.value;
            updateBackgroundPreview();
        });

        document.getElementById('backgroundColorText').addEventListener('input', function(e) {
            document.getElementById('backgroundColor').value = e.target.value;
            updateBackgroundPreview();
        });

        document.getElementById('backgroundType').addEventListener('change', updateBackgroundPreview);

        function updateColorPreview() {
            const primaryColor = document.getElementById('primaryColor').value;
            const secondaryColor = document.getElementById('secondaryColor').value;
            
            // Update CSS variables for real-time preview
            document.documentElement.style.setProperty('--primary-color', primaryColor);
            document.documentElement.style.setProperty('--secondary-color', secondaryColor);
        }

        function updateBackgroundPreview() {
            const backgroundColor = document.getElementById('backgroundColor').value;
            const backgroundType = document.getElementById('backgroundType').value;
            const preview = document.getElementById('backgroundPreview');
            
            let backgroundStyle = '';
            switch(backgroundType) {
                case 'gradient':
                    backgroundStyle = `linear-gradient(135deg, ${backgroundColor} 0%, ${backgroundColor}cc 100%)`;
                    break;
                case 'solid':
                    backgroundStyle = backgroundColor;
                    break;
                case 'pattern':
                    backgroundStyle = `repeating-linear-gradient(45deg, ${backgroundColor}, ${backgroundColor} 10px, ${backgroundColor}88 10px, ${backgroundColor}88 20px)`;
                    break;
                case 'image':
                    backgroundStyle = `${backgroundColor} url('/images/gym-bg.jpg') center/cover`;
                    break;
            }
            
            preview.style.background = backgroundStyle;
        }

        // Save system settings
        function saveSystemSettings() {
            const settings = {
                gymName: document.getElementById('gymName').value,
                gymEmail: document.getElementById('gymEmail').value,
                gymPhone: document.getElementById('gymPhone').value,
                defaultPayment: document.getElementById('defaultPayment').value,
                primaryColor: document.getElementById('primaryColor').value,
                secondaryColor: document.getElementById('secondaryColor').value,
                backgroundColor: document.getElementById('backgroundColor').value,
                backgroundType: document.getElementById('backgroundType').value,
                enableAnnouncements: document.getElementById('enableAnnouncements').checked,
                announcementTitle: document.getElementById('announcementTitle').value,
                announcementText: document.getElementById('announcementText').value,
                announcementType: document.getElementById('announcementType').value,
                announcementDuration: document.getElementById('announcementDuration').value,
                announcementStatus: document.getElementById('announcementStatus').value,
                announcementStartTime: document.getElementById('announcementStartTime').value
            };

            // Send settings to server
            fetch('/admin/settings/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify(settings)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم حفظ الإعدادات بنجاح!');
                    applyThemeToAllPages();
                } else {
                    alert('حدث خطأ: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        }

        // Apply theme to all pages
        function applyThemeToAllPages() {
            const primaryColor = document.getElementById('primaryColor').value;
            const secondaryColor = document.getElementById('secondaryColor').value;
            const backgroundColor = document.getElementById('backgroundColor').value;
            const backgroundType = document.getElementById('backgroundType').value;
            
            // Apply to current page
            applyTheme(primaryColor, secondaryColor, backgroundColor, backgroundType);
            
            // Store in localStorage for other pages
            localStorage.setItem('themeSettings', JSON.stringify({
                primaryColor,
                secondaryColor,
                backgroundColor,
                backgroundType
            }));
        }

        // Apply theme to page
        function applyTheme(primaryColor, secondaryColor, backgroundColor, backgroundType) {
            // Update CSS variables
            document.documentElement.style.setProperty('--primary-color', primaryColor);
            document.documentElement.style.setProperty('--secondary-color', secondaryColor);
            
            // Update background
            let backgroundStyle = '';
            switch(backgroundType) {
                case 'gradient':
                    backgroundStyle = `linear-gradient(135deg, ${backgroundColor} 0%, ${backgroundColor}cc 100%)`;
                    break;
                case 'solid':
                    backgroundStyle = backgroundColor;
                    break;
                case 'pattern':
                    backgroundStyle = `repeating-linear-gradient(45deg, ${backgroundColor}, ${backgroundColor} 10px, ${backgroundColor}88 10px, ${backgroundColor}88 20px)`;
                    break;
                case 'image':
                    backgroundStyle = `${backgroundColor} url('/images/gym-bg.jpg') center/cover`;
                    break;
            }
            
            document.body.style.background = backgroundStyle;
            document.body.style.minHeight = '100vh';
        }

        // Load theme settings on page load
        window.addEventListener('load', function() {
            const savedTheme = localStorage.getItem('themeSettings');
            if (savedTheme) {
                const theme = JSON.parse(savedTheme);
                applyTheme(theme.primaryColor, theme.secondaryColor, theme.backgroundColor, theme.backgroundType);
            }
        });

        // Logout function
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-right-full');
            sidebar.classList.toggle('right-0');
            overlay.classList.toggle('hidden');
        }
        function logout() {
            if (confirm('هل أنت متأكد من تسجيل الخروج؟')) {
                // Create form and submit with POST method
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/logout';
                
                // Add CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    const tokenInput = document.createElement('input');
                    tokenInput.type = 'hidden';
                    tokenInput.name = '_token';
                    tokenInput.value = csrfToken.getAttribute('content');
                    form.appendChild(tokenInput);
                }
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Initialize first section as active
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.nav-item').classList.add('active');
        });

        // Initialize charts when reports section is shown
        function initializeCharts() {
            // Growth Chart
            const growthCtx = document.getElementById('growthChart').getContext('2d');
            new Chart(growthCtx, {
                type: 'line',
                data: {
                    labels: @json(array_column($stats['monthly_growth'], 'month')),
                    datasets: [{
                        label: 'الأعضاء الجدد',
                        data: @json(array_column($stats['monthly_growth'], 'count')),
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: 'white'
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: 'white' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        },
                        y: {
                            ticks: { color: 'white' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        }
                    }
                }
            });

            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: @json(array_column($stats['monthly_revenue_data'], 'month')),
                    datasets: [{
                        label: 'الإيرادات الشهرية',
                        data: @json(array_column($stats['monthly_revenue_data'], 'revenue')),
                        backgroundColor: 'rgba(34, 197, 94, 0.6)',
                        borderColor: 'rgb(34, 197, 94)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: 'white'
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: 'white' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        },
                        y: {
                            ticks: { color: 'white' },
                            grid: { color: 'rgba(255, 255, 255, 0.1)' }
                        }
                    }
                }
            });
        }

        // Initialize charts when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Check if reports section is visible
            const reportsSection = document.getElementById('reports');
            if (reportsSection && reportsSection.classList.contains('active')) {
                // Load Chart.js if not loaded
                if (typeof Chart === 'undefined') {
                    const script = document.createElement('script');
                    script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                    script.onload = initializeCharts;
                    document.head.appendChild(script);
                } else {
                    initializeCharts();
                }
            }
        });

        // Re-initialize charts when switching to reports section
        const originalShowSection = showSection;
        showSection = function(sectionId) {
            originalShowSection(sectionId);
            
            if (sectionId === 'reports') {
                setTimeout(() => {
                    if (typeof Chart === 'undefined') {
                        const script = document.createElement('script');
                        script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                        script.onload = initializeCharts;
                        document.head.appendChild(script);
                    } else {
                        initializeCharts();
                    }
                }, 100);
            }
        };

        // Auto-refresh live dashboard data every 30 seconds
        setInterval(() => {
            const dashboardSection = document.getElementById('dashboard');
            if (dashboardSection && dashboardSection.classList.contains('active')) {
                location.reload();
            }
        }, 30000);
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>
