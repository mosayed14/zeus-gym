<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>حسابي - Zeus Gym</title>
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

        .floating-shape {
            position: absolute;
            opacity: 0.05;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .shape-1 {
            top: 10%;
            left: 10%;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border-radius: 50%;
            animation-delay: 0s;
        }

        .shape-2 {
            top: 70%;
            right: 10%;
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation-delay: 2s;
        }

        .shape-3 {
            bottom: 10%;
            left: 30%;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-radius: 50%;
            animation-delay: 4s;
        }

        .profile-avatar {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            border: 3px solid rgba(255, 255, 255, 0.1);
        }

        .badge-status {
            background: rgba(34, 197, 94, 0.1);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .badge-pending {
            background: rgba(251, 191, 36, 0.1);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .badge-expired {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .nav-item {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .nav-item:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            transform: translateX(5px);
        }

        .nav-item.active {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border-right: 3px solid #3b82f6;
            transform: translateX(0);
        }

        .progress-bar {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 9999px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            height: 100%;
            transition: width 0.3s ease;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }
        
        .payment-modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }
        
        .payment-modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .payment-modal-content {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .input-glass:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
        }
        
        .select-glass {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }
        
        .select-glass:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #3b82f6;
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
        }
        
        .select-glass option {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            border: none;
        }

        /* Announcement Styles */
        .announcement-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .announcement-info {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(37, 99, 235, 0.9));
        }

        .announcement-warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.9), rgba(217, 119, 6, 0.9));
        }

        .announcement-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(5, 150, 105, 0.9));
        }

        .announcement-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.9), rgba(220, 38, 38, 0.9));
        }

        .notification-badge {
            background: #ef4444;
            color: white;
            border-radius: 9999px;
            padding: 0.125rem 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Floating Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>

    <!-- Navigation -->
    <nav class="glass-morphism-dark p-4 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 space-x-reverse">
                <i class="fas fa-dumbbell text-blue-500 text-2xl"></i>
                <h1 class="text-2xl font-bold gradient-text">Zeus Gym</h1>
            </div>
            <div class="flex items-center space-x-6 space-x-reverse">
                <button onclick="toggleNotifications()" class="nav-link relative">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="notification-badge">3</span>
                </button>
                <div class="flex items-center space-x-3 space-x-reverse">
                    <div class="text-left">
                        <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->roles->first()->name }}</p>
                    </div>
                    <div class="profile-avatar w-10 h-10 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <button onclick="logout()" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex">
        <!-- Sidebar -->
        <aside class="glass-morphism-dark w-64 min-h-screen p-4">
            <div class="space-y-6">
                <!-- User Profile Summary -->
                <div class="text-center">
                    <div class="profile-avatar w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-white">{{ auth()->user()->name }}</h3>
                    <p class="text-sm text-gray-400">{{ auth()->user()->email }}</p>
                    <div class="mt-2">
                        @if(auth()->user()->account_status === 'active')
                            <span class="badge-status px-3 py-1 rounded-full text-xs">نشط</span>
                        @elseif(auth()->user()->account_status === 'pending')
                            <span class="badge-pending px-3 py-1 rounded-full text-xs">في انتظار الموافقة</span>
                        @else
                            <span class="badge-expired px-3 py-1 rounded-full text-xs">غير نشط</span>
                        @endif
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="space-y-1 flex flex-col">
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('overview')">
                        <i class="fas fa-home ml-2"></i>نظرة عامة
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('profile')">
                        <i class="fas fa-user ml-2"></i>الملف الشخصي
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('subscription')">
                        <i class="fas fa-crown ml-2"></i>الاشتراك
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('training-videos')">
                        <i class="fas fa-video ml-2"></i>فيديوهات التدريب
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('payments')">
                        <i class="fas fa-credit-card ml-2"></i>المدفوعات
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('classes')">
                        <i class="fas fa-dumbbell ml-2"></i>الفصول التدريبية
                    </div>
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('bookings')">
                        <i class="fas fa-calendar ml-2"></i>الحجوزات
                    </div>
                    @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                    <div class="nav-item rounded-lg p-3 text-gray-300" onclick="showSection('admin')">
                        <i class="fas fa-cog ml-2"></i>لوحة التحكم
                    </div>
                    <a href="{{ route('admin.members') }}" class="nav-item rounded-lg p-3 text-gray-300 block">
                        <i class="fas fa-users ml-2"></i>إدارة الأعضاء
                    </a>
                    @endif
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-6">
            <!-- Overview Section -->
            <section id="overview" class="content-section active">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">مرحباً، {{ auth()->user()->name }}</h2>
                    <p class="text-gray-400">آخر تسجيل دخول: {{ auth()->user()->last_login_at ? (is_string(auth()->user()->last_login_at) ? auth()->user()->last_login_at : auth()->user()->last_login_at->format('Y-m-d H:i')) : 'غير متوفر' }}</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    @php
                        $stats = app('App\Http\Controllers\DashboardController')->getDashboardStats();
                    @endphp
                    
                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-check text-blue-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ $stats['sessions_this_month'] }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">جلسات هذا الشهر</p>
                        <div class="mt-2 progress-bar h-2">
                            <div class="progress-fill" style="width: {{ min($stats['sessions_this_month'] * 5, 100) }}%"></div>
                        </div>
                    </div>

                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-crown text-green-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ is_string($stats['remaining_sessions']) ? $stats['remaining_sessions'] : $stats['remaining_sessions'] }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">جلسات متبقية</p>
                        <div class="mt-2 progress-bar h-2">
                            <?php
                                $progress = 0;
                                if (!is_string($stats['remaining_sessions']) && $stats['remaining_sessions'] > 0) {
                                    $totalSessions = $stats['remaining_sessions'] + $stats['sessions_this_month'];
                                    $progress = $totalSessions > 0 ? ($stats['remaining_sessions'] / $totalSessions) * 100 : 0;
                                } elseif (is_string($stats['remaining_sessions'])) {
                                    $progress = 100; // Unlimited
                                }
                            ?>
                            <div class="progress-fill" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>

                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-dumbbell text-purple-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ $stats['bookings_this_week'] }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">حجوزات هذا الأسبوع</p>
                        <div class="mt-2 progress-bar h-2">
                            <div class="progress-fill" style="width: {{ min($stats['bookings_this_week'] * 20, 100) }}%"></div>
                        </div>
                    </div>

                    <div class="stat-card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-yellow-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-fire text-yellow-400 text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold text-white">{{ $stats['consecutive_days'] }}</span>
                        </div>
                        <p class="text-gray-400 text-sm">أيام متتالية</p>
                        <div class="mt-2 progress-bar h-2">
                            <div class="progress-fill" style="width: {{ min($stats['consecutive_days'] * 12, 100) }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="glass-morphism-dark rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-white mb-4">النشاط الأخير</h3>
                    @if(!empty($stats['recent_activities']))
                        <div class="space-y-4">
                            @foreach($stats['recent_activities'] as $activity)
                            <div class="flex items-center justify-between p-3 bg-gray-800 bg-opacity-30 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-{{ $activity['color'] }}-500 bg-opacity-20 rounded-lg flex items-center justify-center ml-3">
                                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">{{ $activity['title'] }}</p>
                                        <p class="text-gray-400 text-sm">{{ $activity['description'] }}</p>
                                    </div>
                                </div>
                                <span class="text-gray-400 text-sm">{{ $activity['time'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-clock text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-400">لا يوجد نشاط مؤخر</p>
                            <p class="text-gray-500 text-sm mt-2">ابدأ بالحضور أو حجز الفصول لرؤية نشاطك هنا</p>
                        </div>
                    @endif
                </div>
            </section>

            <!-- Profile Section -->
            <section id="profile" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الملف الشخصي</h2>
                    @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                        <p class="text-gray-400">إدارة معلومات حسابك الإداري</p>
                    @else
                        <p class="text-gray-400">إدارة معلوماتك الشخصية</p>
                    @endif
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                        <!-- Admin Profile Form (Simplified) -->
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">اسم المستخدم</label>
                                    <input type="text" value="{{ auth()->user()->name }}" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">البريد الإلكتروني</label>
                                    <input type="email" value="{{ auth()->user()->email }}" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">كلمة المرور الجديدة</label>
                                    <div class="relative">
                                        <input type="password" placeholder="اتركها فارغة إذا لم ترد التغيير" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                        <button type="button" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-400 transition-colors">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">تأكيد كلمة المرور</label>
                                    <div class="relative">
                                        <input type="password" placeholder="أعد إدخال كلمة المرور الجديدة" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                        <button type="button" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-400 transition-colors">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Admin Info -->
                            <div class="bg-blue-500 bg-opacity-10 border border-blue-500 border-opacity-30 rounded-lg p-4">
                                <div class="flex items-center text-blue-400 mb-2">
                                    <i class="fas fa-info-circle ml-2"></i>
                                    <span class="font-medium">معلومات الحساب الإداري</span>
                                </div>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">الدور:</span>
                                        <span class="text-white font-medium">{{ auth()->user()->roles->first()->name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">حالة الحساب:</span>
                                        <span class="text-green-400 font-medium">نشط</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">الرقم التعريفي:</span>
                                        <span class="text-white font-medium">{{ auth()->user()->card_id }}</span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                                <i class="fas fa-save ml-2"></i>حفظ التغييرات
                            </button>
                        </form>
                    @else
                        <!-- Regular User Profile Form (Full) -->
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">الاسم الكامل</label>
                                    <input type="text" value="{{ auth()->user()->name }}" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">البريد الإلكتروني</label>
                                    <input type="email" value="{{ auth()->user()->email }}" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">رقم الهاتف</label>
                                    <input type="tel" value="{{ auth()->user()->phone }}" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-gray-300 text-sm font-medium mb-2">تاريخ الميلاد</label>
                                    <input type="date" value="{{ auth()->user()->birth_date ? (is_string(auth()->user()->birth_date) ? auth()->user()->birth_date : auth()->user()->birth_date->format('Y-m-d')) : '' }}" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">العنوان</label>
                                <textarea rows="3" class="glass-morphism w-full px-4 py-3 rounded-lg text-white bg-opacity-10 border border-gray-600 focus:border-blue-500 focus:outline-none">{{ auth()->user()->address }}</textarea>
                            </div>
                            <button type="submit" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                                حفظ التغييرات
                            </button>
                        </form>
                    @endif
                </div>
            </section>

            <!-- Training Videos Section (All Users) -->
            <section id="training-videos" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">فيديوهات التدريب</h2>
                    <p class="text-gray-400">تعلم تقنيات التدريب الصحيحة من المدربين المحترفين</p>
                </div>

                <!-- Featured Videos -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <div class="glass-morphism-dark rounded-xl overflow-hidden hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="window.location.href='/training-videos'">
                        <div class="relative">
                            <div class="h-48 bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-play-circle text-white text-6xl"></i>
                            </div>
                            <div class="absolute top-2 right-2 bg-black bg-opacity-75 px-2 py-1 rounded text-xs text-white">
                                30 دقيقة
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-white mb-2">تمارين القوة للمبتدئين</h3>
                            <p class="text-gray-400 text-sm mb-3">تعلم أساسيات تمارين القوة بشكل صحيح</p>
                            <div class="flex items-center justify-between text-sm text-gray-400">
                                <span><i class="fas fa-user ml-1"></i>أحمد المدرب</span>
                                <span><i class="fas fa-eye ml-1"></i>1,234</span>
                            </div>
                        </div>
                    </div>

                    <div class="glass-morphism-dark rounded-xl overflow-hidden hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="window.location.href='/training-videos'">
                        <div class="relative">
                            <div class="h-48 bg-gradient-to-br from-green-600 to-teal-600 flex items-center justify-center">
                                <i class="fas fa-play-circle text-white text-6xl"></i>
                            </div>
                            <div class="absolute top-2 right-2 bg-black bg-opacity-75 px-2 py-1 rounded text-xs text-white">
                                45 دقيقة
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-white mb-2">تمارين الكارديو الحارقة</h3>
                            <p class="text-gray-400 text-sm mb-3">تمارين كارديو عالية الشدة لحرق الدهون</p>
                            <div class="flex items-center justify-between text-sm text-gray-400">
                                <span><i class="fas fa-user ml-1"></i>سارة المدربة</span>
                                <span><i class="fas fa-eye ml-1"></i>892</span>
                            </div>
                        </div>
                    </div>

                    <div class="glass-morphism-dark rounded-xl overflow-hidden hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="window.location.href='/training-videos'">
                        <div class="relative">
                            <div class="h-48 bg-gradient-to-br from-orange-600 to-red-600 flex items-center justify-center">
                                <i class="fas fa-play-circle text-white text-6xl"></i>
                            </div>
                            <div class="absolute top-2 right-2 bg-black bg-opacity-75 px-2 py-1 rounded text-xs text-white">
                                25 دقيقة
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-white mb-2">شد البطن والخصر</h3>
                            <p class="text-gray-400 text-sm mb-3">تمارين مركزة لتقوية عضلات البطن</p>
                            <div class="flex items-center justify-between text-sm text-gray-400">
                                <span><i class="fas fa-user ml-1"></i>محمد المدرب</span>
                                <span><i class="fas fa-eye ml-1"></i>2,156</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- View All Button -->
                <div class="text-center">
                    <a href="/training-videos" class="btn-primary px-8 py-3 rounded-lg text-white font-medium inline-block">
                        <i class="fas fa-video ml-2"></i>عرض جميع الفيديوهات
                    </a>
                </div>
            </section>

            <!-- Payment Management Section (Admin & Super Admin Only) -->
            @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
            <section id="payment-management" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">إدارة المدفوعات</h2>
                    <p class="text-gray-400">تعديل وإضافة المدفوعات وإدارة جميع المعاملات المالية</p>
                </div>

                <!-- Stats and Actions -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
                    <div class="glass-morphism-dark rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-yellow-400 mb-2">12</div>
                        <p class="text-gray-400">في انتظار المراجعة</p>
                    </div>
                    <div class="glass-morphism-dark rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-green-400 mb-2">24</div>
                        <p class="text-gray-400">مدفوعات اليوم</p>
                    </div>
                    <div class="glass-morphism-dark rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-blue-400 mb-2">15,600 ج.م</div>
                        <p class="text-gray-400">إجمالي اليوم</p>
                    </div>
                    <div class="glass-morphism-dark rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-purple-400 mb-2">89%</div>
                        <p class="text-gray-400">معدل الموافقة</p>
                    </div>
                    <div class="glass-morphism-dark rounded-xl p-6 text-center">
                        <button onclick="showAddPaymentModal()" class="btn-primary w-full py-3 px-4 rounded-lg text-white font-medium">
                            <i class="fas fa-plus ml-2"></i>إضافة دفع جديد
                        </button>
                    </div>
                </div>

                <!-- Search and Filters -->
                <div class="glass-morphism-dark rounded-xl p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div class="md:col-span-2">
                            <div class="relative">
                                <input 
                                    type="text" 
                                    id="paymentSearchInput"
                                    placeholder="البحث بالاسم أو البريد الإلكتروني..."
                                    class="search-input w-full px-4 py-3 pr-10 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                >
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        
                        <!-- Status Filter -->
                        <div>
                            <select id="paymentStatusFilter" class="filter-select w-full px-4 py-3 rounded-lg text-white focus:outline-none">
                                <option value="">جميع الحالات</option>
                                <option value="pending">في انتظار</option>
                                <option value="approved">موافق عليه</option>
                                <option value="rejected">مرفوض</option>
                            </select>
                        </div>
                        
                        <!-- Method Filter -->
                        <div>
                            <select id="paymentMethodFilter" class="filter-select w-full px-4 py-3 rounded-lg text-white focus:outline-none">
                                <option value="">جميع الطرق</option>
                                <option value="bank_transfer">تحويل بنكي</option>
                                <option value="instapay">انستا باي</option>
                                <option value="vodafone_cash">فودافون كاش</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="glass-morphism-dark rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-800 bg-opacity-50">
                                <tr>
                                    <th class="text-right text-gray-400 p-3">المستخدم</th>
                                    <th class="text-right text-gray-400 p-3">المبلغ</th>
                                    <th class="text-right text-gray-400 p-3">طريقة الدفع</th>
                                    <th class="text-right text-gray-400 p-3">التاريخ</th>
                                    <th class="text-right text-gray-400 p-3">الحالة</th>
                                    <th class="text-right text-gray-400 p-3">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="allPaymentsTableBody">
                                <!-- Sample Data -->
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center ml-3">
                                                <i class="fas fa-user text-blue-400"></i>
                                            </div>
                                            <div>
                                                <p class="text-white font-medium">أحمد محمد</p>
                                                <p class="text-gray-400 text-sm">ahmed@email.com</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3 text-white">800 ج.م</td>
                                    <td class="p-3 text-white">تحويل بنكي</td>
                                    <td class="p-3 text-gray-400">2026-05-06</td>
                                    <td class="p-3">
                                        <span class="badge-pending px-2 py-1 rounded-full text-xs">في انتظار</span>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex space-x-2 space-x-reverse">
                                            <button onclick="editPayment(1, '800', 'bank_transfer', 'ملاحظات')" class="text-yellow-400 hover:text-yellow-300" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-green-400 hover:text-green-300" title="قبول">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="text-red-400 hover:text-red-300" title="رفض">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-green-500 bg-opacity-20 rounded-full flex items-center justify-center ml-3">
                                                <i class="fas fa-user text-green-400"></i>
                                            </div>
                                            <div>
                                                <p class="text-white font-medium">سارة أحمد</p>
                                                <p class="text-gray-400 text-sm">sara@email.com</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3 text-white">500 ج.م</td>
                                    <td class="p-3 text-white">انستا باي</td>
                                    <td class="p-3 text-gray-400">2026-05-06</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded-full text-xs">موافق عليه</span>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex space-x-2 space-x-reverse">
                                            <button onclick="editPayment(2, '500', 'instapay', 'ملاحظات')" class="text-yellow-400 hover:text-yellow-300" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-blue-400 hover:text-blue-300" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            @endif

            <!-- Subscription Section -->
            <section id="subscription" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الاشتراك</h2>
                    @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                        <p class="text-gray-400">إدارة طلبات الاشتراكات الواردة من المستخدمين</p>
                    @else
                        <p class="text-gray-400">إدارة اشتراكك وخططك الحالية</p>
                    @endif
                </div>

                @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                    <!-- Admin Subscription Requests -->
                    <div class="glass-morphism-dark rounded-xl p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-semibold text-white">طلبات الاشتراكات</h3>
                            <div class="flex items-center space-x-4 space-x-reverse">
                                <span class="text-yellow-400 text-sm">
                                    <i class="fas fa-clock ml-1"></i>
                                    {{ $pendingRequests->count() }} طلبات في انتظار
                                </span>
                                <span class="text-green-400 text-sm">
                                    <i class="fas fa-check ml-1"></i>
                                    {{ $approvedTodayCount }} معتمدة اليوم
                                </span>
                            </div>
                        </div>

                        <!-- Subscription Requests Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="text-right text-gray-400 border-b border-gray-700">
                                    <tr>
                                        <th class="pb-3 text-sm">المستخدم</th>
                                        <th class="pb-3 text-sm">الخطة</th>
                                        <th class="pb-3 text-sm">المبلغ</th>
                                        <th class="pb-3 text-sm">التاريخ</th>
                                        <th class="pb-3 text-sm">الحالة</th>
                                        <th class="pb-3 text-sm">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="text-white">
                                    @forelse($pendingRequests as $sub)
                                    <tr class="border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30" data-sub-id="{{ $sub->id }}">
                                        <td class="py-4">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-{{ $sub->status === 'active' ? 'green' : 'blue' }}-500 bg-opacity-20 rounded-full flex items-center justify-center ml-3">
                                                    <i class="fas fa-user text-{{ $sub->status === 'active' ? 'green' : 'blue' }}-400 text-sm"></i>
                                                </div>
                                                <div>
                                                    <p class="font-medium">{{ $sub->user->name ?? $sub->user->email ?? '—' }}</p>
                                                    <p class="text-gray-400 text-sm">{{ $sub->user->email ?? '' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4">{{ $sub->subscriptionPlan->name ?? '—' }}</td>
                                        <td class="py-4">{{ number_format($sub->subscriptionPlan->price ?? 0) }} ج.م</td>
                                        <td class="py-4 text-gray-400">{{ $sub->created_at->format('Y-m-d') }}</td>
                                        <td class="py-4">
                                            @if($sub->status === 'pending')
                                                <span class="badge-pending px-2 py-1 rounded-full text-xs">في انتظار</span>
                                            @elseif($sub->status === 'active')
                                                <span class="badge-status px-2 py-1 rounded-full text-xs">معتمدة</span>
                                            @else
                                                <span class="text-gray-400 px-2 py-1 rounded-full text-xs">{{ $sub->status }}</span>
                                            @endif
                                        </td>
                                    <td class="py-4">
                                        <div class="flex space-x-2 space-x-reverse">
                                            @if($sub->status === 'pending')
                                            <button onclick="approveSubscription({{ $sub->id }})" class="text-green-400 hover:text-green-300" title="قبول">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button onclick="rejectSubscription({{ $sub->id }})" class="text-red-400 hover:text-red-300" title="رفض">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            @endif
                                            <button class="text-blue-400 hover:text-blue-300" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-gray-400">
                                            <i class="fas fa-inbox text-3xl mb-2"></i>
                                            <p>لا توجد طلبات اشتراك</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-6 flex justify-between items-center">
                            <div class="text-gray-400 text-sm">
                                إجمالي الطلبات: {{ $pendingRequests->count() + $approvedTodayCount }} ({{ $pendingRequests->count() }} في انتظار، {{ $approvedTodayCount }} معتمدة)
                            </div>
                            <div class="space-x-3 space-x-reverse">
                                <a href="{{ route('admin.export.subscriptions') }}" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                                    <i class="fas fa-download ml-2"></i>تصدير تقرير
                                </a>
                                <button class="glass-morphism-dark px-4 py-2 rounded-lg text-white text-sm hover:bg-gray-700" onclick="location.reload()">
                                    <i class="fas fa-sync ml-2"></i>تحديث
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Regular User Subscription -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Current Subscription -->
                        <div class="glass-morphism-dark rounded-xl p-6">
                            <h3 class="text-xl font-semibold text-white mb-4">الاشتراك الحالي</h3>
                            @if($activeSubscription)
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-400">نوع الاشتراك</span>
                                        <span class="text-white font-medium">{{ $activeSubscription->subscriptionPlan->name ?? '—' }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-400">الجلسات المتبقية</span>
                                        <span class="text-white font-medium">
                                            @if($activeSubscription->remaining_sessions === null)
                                                غير محدود
                                            @else
                                                {{ $activeSubscription->remaining_sessions }}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-400">تاريخ الانتهاء</span>
                                        <span class="text-white font-medium">{{ $activeSubscription->end_date->format('Y-m-d') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-400">الحالة</span>
                                        <span class="badge-status px-3 py-1 rounded-full text-xs">{{ $activeSubscription->status === 'active' ? 'نشط' : ($activeSubscription->status === 'expired' ? 'منتهي' : $activeSubscription->status) }}</span>
                                    </div>
                                </div>
                                @php
                                    $totalSessions = $activeSubscription->subscriptionPlan->session_count ?? null;
                                    $usedSessions = $totalSessions !== null ? max(0, $totalSessions - $activeSubscription->remaining_sessions) : 0;
                                    $usagePercent = $totalSessions > 0 ? round(($usedSessions / $totalSessions) * 100) : 0;
                                @endphp
                                @if($totalSessions !== null)
                                <div class="mt-6">
                                    <div class="progress-bar h-3">
                                        <div class="progress-fill" style="width: {{ $usagePercent }}%"></div>
                                    </div>
                                    <p class="text-gray-400 text-sm mt-2">{{ $usagePercent }}% من الجلسات مستخدمة</p>
                                </div>
                                @endif
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-crown text-gray-400 text-4xl mb-4"></i>
                                    <p class="text-gray-400">لا يوجد اشتراك نشط حالياً</p>
                                    <p class="text-gray-500 text-sm mt-2">اختر خطة من الأسفل للاشتراك</p>
                                </div>
                            @endif
                            <button onclick="showRenewalModal()" class="btn-primary w-full mt-6 px-4 py-3 rounded-lg text-white font-medium">
                                تجديد الاشتراك
                            </button>
                        </div>

                        <!-- Available Plans -->
                        <div class="glass-morphism-dark rounded-xl p-6">
                            <h3 class="text-xl font-semibold text-white mb-4">خطط متاحة</h3>
                            <div class="space-y-3">
                                @forelse($subscriptionPlans as $plan)
                                <div class="border border-gray-600 rounded-lg p-4 hover:border-blue-500 transition-colors cursor-pointer">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="text-white font-medium">{{ $plan->name }}</h4>
                                            <p class="text-gray-400 text-sm">
                                                @if($plan->session_count === null)
                                                    غير محدود
                                                @else
                                                    {{ $plan->session_count }} جلسة
                                                @endif
                                                @if($plan->duration_type === 'months')
                                                    / شهرياً
                                                @elseif($plan->duration_type === 'years')
                                                    / سنوياً
                                                @else
                                                    / {{ $plan->duration }} {{ $plan->duration_type }}
                                                @endif
                                            </p>
                                        </div>
                                        <span class="text-blue-400 font-bold">{{ number_format($plan->price) }} ج.م</span>
                                    </div>
                                </div>
                                @empty
                                <p class="text-gray-400 text-center py-4">لا توجد خطط متاحة حالياً</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endif
            </section>

            <!-- Attendance Section -->
            <section id="attendance" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">سجل الحضور</h2>
                    <p class="text-gray-400">سجل حضورك وتتبع الجلسات</p>
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    <!-- Attendance Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">45</div>
                            <p class="text-gray-400 text-sm">إجمالي الجلسات</p>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-400">38</div>
                            <p class="text-gray-400 text-sm">حضور</p>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-400">7</div>
                            <p class="text-gray-400 text-sm">غياب</p>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-400">84%</div>
                            <p class="text-gray-400 text-sm">نسبة الحضور</p>
                        </div>
                    </div>

                    <!-- Attendance Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-600">
                                    <th class="text-right text-gray-400 p-3">التاريخ</th>
                                    <th class="text-right text-gray-400 p-3">وقت الدخول</th>
                                    <th class="text-right text-gray-400 p-3">وقت الخروج</th>
                                    <th class="text-right text-gray-400 p-3">المدة</th>
                                    <th class="text-right text-gray-400 p-3">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">2026-05-05</td>
                                    <td class="p-3 text-white">09:30 ص</td>
                                    <td class="p-3 text-white">11:00 ص</td>
                                    <td class="p-3 text-white">1.5 ساعة</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded text-xs">حضر</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">2026-05-04</td>
                                    <td class="p-3 text-white">06:00 ص</td>
                                    <td class="p-3 text-white">07:30 ص</td>
                                    <td class="p-3 text-white">1.5 ساعة</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded text-xs">حضر</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">2026-05-03</td>
                                    <td class="p-3 text-gray-400">-</td>
                                    <td class="p-3 text-gray-400">-</td>
                                    <td class="p-3 text-gray-400">-</td>
                                    <td class="p-3">
                                        <span class="badge-pending px-2 py-1 rounded text-xs">غائب</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Payments Section -->
            <section id="payments" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">المدفوعات</h2>
                    <p class="text-gray-400">سجل المدفوعات والفواتير</p>
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    <!-- Payment Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">2,400 ج.م</div>
                            <p class="text-gray-400 text-sm">إجمالي المدفوعات</p>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-400">800 ج.م</div>
                            <p class="text-gray-400 text-sm">آخر دفعة</p>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-400">3</div>
                            <p class="text-gray-400 text-sm">عدد المعاملات</p>
                        </div>
                    </div>

                    <!-- Payments Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-600">
                                    <th class="text-right text-gray-400 p-3">التاريخ</th>
                                    <th class="text-right text-gray-400 p-3">الوصف</th>
                                    <th class="text-right text-gray-400 p-3">المبلغ</th>
                                    <th class="text-right text-gray-400 p-3">طريقة الدفع</th>
                                    <th class="text-right text-gray-400 p-3">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">2026-05-01</td>
                                    <td class="p-3 text-white">تجديد اشتراك شهري</td>
                                    <td class="p-3 text-white font-medium">800 ج.م</td>
                                    <td class="p-3 text-white">تحويل بنكي</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded text-xs">مدفوع</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">2026-04-01</td>
                                    <td class="p-3 text-white">تجديد اشتراك شهري</td>
                                    <td class="p-3 text-white font-medium">800 ج.م</td>
                                    <td class="p-3 text-white">بطاقة ائتمان</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded text-xs">مدفوع</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">2026-03-01</td>
                                    <td class="p-3 text-white">اشتراك جديد</td>
                                    <td class="p-3 text-white font-medium">800 ج.م</td>
                                    <td class="p-3 text-white">كاش</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded text-xs">مدفوع</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Classes Section -->
            <section id="classes" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الفصول التدريبية</h2>
                    <p class="text-gray-400">استعرض وحجز الفصول التدريبية المتاحة</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Class Card 1 -->
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-blue-500 bg-opacity-20 text-blue-400 px-3 py-1 rounded-full text-sm">قوة</span>
                            <span class="text-green-400 font-medium">متاح</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">CrossFit Training</h3>
                        <p class="text-gray-400 text-sm mb-4">تدريب عالي الشدة لبناء القوة والتحمل</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">المدرب:</span>
                                <span class="text-white">أحمد محمد</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">المدة:</span>
                                <span class="text-white">60 دقيقة</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">السعة:</span>
                                <span class="text-white">15/20</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">التوقيت:</span>
                                <span class="text-white">9:00 ص</span>
                            </div>
                        </div>
                        <button onclick="bookClass('CrossFit Training', '2026-05-06', '09:00', '150')" class="btn-primary w-full mt-4 px-4 py-2 rounded-lg text-white font-medium">
                            حجز الآن
                        </button>
                    </div>

                    <!-- Class Card 2 -->
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-green-500 bg-opacity-20 text-green-400 px-3 py-1 rounded-full text-sm">مرونة</span>
                            <span class="text-green-400 font-medium">متاح</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">Yoga Flow</h3>
                        <p class="text-gray-400 text-sm mb-4">جلسات يوجا لزيادة المرونة والاسترخاء</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">المدربة:</span>
                                <span class="text-white">سارة أحمد</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">المدة:</span>
                                <span class="text-white">75 دقيقة</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">السعة:</span>
                                <span class="text-white">8/15</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">التوقيت:</span>
                                <span class="text-white">6:00 م</span>
                            </div>
                        </div>
                        <button onclick="bookClass('Yoga Flow', '2026-05-07', '18:00', '120')" class="btn-primary w-full mt-4 px-4 py-2 rounded-lg text-white font-medium">
                            حجز الآن
                        </button>
                    </div>

                    <!-- Class Card 3 -->
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-purple-500 bg-opacity-20 text-purple-400 px-3 py-1 rounded-full text-sm">كارديو</span>
                            <span class="text-yellow-400 font-medium">شبه ممتلئ</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">HIIT Cardio</h3>
                        <p class="text-gray-400 text-sm mb-4">تمارين عالية الشدة لحرق الدهون</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">المدرب:</span>
                                <span class="text-white">محمد علي</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">المدة:</span>
                                <span class="text-white">45 دقيقة</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">السعة:</span>
                                <span class="text-white">23/25</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">التوقيت:</span>
                                <span class="text-white">7:00 ص</span>
                            </div>
                        </div>
                        <button onclick="bookClass('HIIT Cardio', '2026-05-08', '07:00', '100')" class="btn-primary w-full mt-4 px-4 py-2 rounded-lg text-white font-medium">
                            حجز الآن
                        </button>
                    </div>
                </div>
            </section>

            <!-- Bookings Section -->
            <section id="bookings" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">الحجوزات</h2>
                    <p class="text-gray-400">إدارة حجوزاتك للفصول التدريبية</p>
                </div>

                <div class="glass-morphism-dark rounded-xl p-6">
                    <!-- Upcoming Bookings -->
                    <h3 class="text-xl font-semibold text-white mb-4">الحجوزات القادمة</h3>
                    <div class="space-y-4 mb-8">
                        <div class="border border-gray-600 rounded-lg p-4 hover:border-blue-500 transition-colors">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-white font-medium">Yoga Flow</h4>
                                    <p class="text-gray-400 text-sm">غداً 6:00 م - 75 دقيقة</p>
                                    <p class="text-gray-400 text-sm">المدربة: سارة أحمد</p>
                                </div>
                                <div class="text-left">
                                    <span class="badge-status px-3 py-1 rounded-full text-xs">محجوز</span>
                                    <button class="text-red-400 hover:text-red-300 text-sm mt-2 block">إلغاء الحجز</button>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-600 rounded-lg p-4 hover:border-blue-500 transition-colors">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-white font-medium">CrossFit Training</h4>
                                    <p class="text-gray-400 text-sm">2026-05-07 9:00 ص - 60 دقيقة</p>
                                    <p class="text-gray-400 text-sm">المدرب: أحمد محمد</p>
                                </div>
                                <div class="text-left">
                                    <span class="badge-status px-3 py-1 rounded-full text-xs">محجوز</span>
                                    <button class="text-red-400 hover:text-red-300 text-sm mt-2 block">إلغاء الحجز</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Past Bookings -->
                    <h3 class="text-xl font-semibold text-white mb-4">الحجوزات السابقة</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-600">
                                    <th class="text-right text-gray-400 p-3">الفصل</th>
                                    <th class="text-right text-gray-400 p-3">التاريخ</th>
                                    <th class="text-right text-gray-400 p-3">الوقت</th>
                                    <th class="text-right text-gray-400 p-3">المدرب</th>
                                    <th class="text-right text-gray-400 p-3">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">HIIT Cardio</td>
                                    <td class="p-3 text-white">2026-05-03</td>
                                    <td class="p-3 text-white">7:00 ص</td>
                                    <td class="p-3 text-white">محمد علي</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded text-xs">حضر</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                                    <td class="p-3 text-white">Strength Training</td>
                                    <td class="p-3 text-white">2026-05-01</td>
                                    <td class="p-3 text-white">5:00 م</td>
                                    <td class="p-3 text-white">خالد محمود</td>
                                    <td class="p-3">
                                        <span class="badge-status px-2 py-1 rounded text-xs">حضر</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Admin Section -->
            @if(auth()->user()->hasRole(['Admin', 'Super Admin', 'Reception']))
            <section id="admin" class="content-section">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold gradient-text mb-2">لوحة التحكم</h2>
                    <p class="text-gray-400">إدارة النظام والتحكم في جميع الوظائف</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Payment Requests -->
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="window.location.href='{{ route('payment.requests') }}'">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-credit-card text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">طلبات الدفع</h3>
                        <p class="text-gray-400 text-sm mb-4">مراجعة والموافقة على المدفوعات</p>
                        <div class="text-2xl font-bold text-white">12</div>
                        <p class="text-gray-400 text-xs">في انتظار الموافقة</p>
                    </div>

                    @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                    <!-- Control Panel -->
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="window.location.href='{{ route('admin.control-panel') }}'">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-700 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-cogs text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">لوحة التحكم الشاملة</h3>
                        <p class="text-gray-400 text-sm mb-4">إدارة كافة جوانب النظام</p>
                        <div class="text-2xl font-bold text-white">9</div>
                        <p class="text-gray-400 text-xs">وحدات تحكم</p>
                    </div>

                    <!-- User Approvals -->
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="window.location.href='{{ route('admin.user-approvals') }}'">
                        <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-user-check text-blue-400 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">موافقات المستخدمين</h3>
                        <p class="text-gray-400 text-sm mb-4">مراجعة طلبات التسجيل</p>
                        <div class="text-2xl font-bold text-white">5</div>
                        <p class="text-gray-400 text-xs">في انتظار الموافقة</p>
                    </div>

                    <!-- Payment Management (Admin & Super Admin Only) -->
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="showPaymentManagement()">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-teal-600 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-wallet text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">إدارة المدفوعات</h3>
                        <p class="text-gray-400 text-sm mb-4">تعديل وإضافة المدفوعات</p>
                        <div class="text-2xl font-bold text-white">45</div>
                        <p class="text-gray-400 text-xs">إجمالي المدفوعات</p>
                    </div>
                    @endif

                    <!-- Classes Management -->
                    @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                    <div class="glass-morphism-dark rounded-xl p-6 hover:transform hover:scale-105 transition-transform cursor-pointer" onclick="window.location.href='{{ route('admin.control-panel') }}#classes'">
                        <div class="w-12 h-12 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-dumbbell text-green-400 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">إدارة الفصول</h3>
                        <p class="text-gray-400 text-sm mb-4">إنشاء وإدارة الفصول التدريبية</p>
                        <div class="text-2xl font-bold text-white">24</div>
                        <p class="text-gray-400 text-xs">فصول نشطة</p>
                    </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="glass-morphism-dark rounded-xl p-6 mt-6">
                    <h3 class="text-xl font-semibold text-white mb-4">إجراءات سريعة</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('payment.requests') }}" class="btn-primary px-4 py-3 rounded-lg text-white font-medium text-center block">
                            <i class="fas fa-credit-card ml-2"></i>طلبات الدفع
                        </a>
                        @if(auth()->user()->hasRole(['Admin', 'Super Admin']))
                        <a href="{{ route('admin.control-panel') }}" class="btn-primary px-4 py-3 rounded-lg text-white font-medium text-center block">
                            <i class="fas fa-cogs ml-2"></i>لوحة التحكم الشاملة
                        </a>
                        <a href="{{ route('admin.user-approvals') }}" class="btn-primary px-4 py-3 rounded-lg text-white font-medium text-center block">
                            <i class="fas fa-user-check ml-2"></i>موافقات المستخدمين
                        </a>
                        @endif
                    </div>
                </div>
            </section>
            @endif

        </main>
    </div>

    <!-- Edit Payment Modal -->
    <div id="editPaymentModal" class="payment-modal">
        <div class="payment-modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">تعديل بيانات الدفع</h3>
                <button onclick="closePaymentModal('editPaymentModal')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editPaymentForm" class="space-y-4">
                <input type="hidden" id="editPaymentId" name="payment_id">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">المبلغ</label>
                    <input type="number" name="amount" step="0.01" required class="input-glass w-full px-4 py-3 rounded-lg text-white">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">طريقة الدفع</label>
                    <select name="payment_method" class="select-glass w-full px-4 py-3 rounded-lg text-white">
                        <option value="bank_transfer">تحويل بنكي</option>
                        <option value="instapay">انستا باي</option>
                        <option value="vodafone_cash">فودافون كاش</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات</label>
                    <textarea name="notes" rows="3" class="input-glass w-full px-4 py-3 rounded-lg text-white"></textarea>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <button type="submit" class="btn-primary flex-1 py-3 rounded-lg text-white font-medium">
                        حفظ التغييرات
                    </button>
                    <button type="button" onclick="closePaymentModal('editPaymentModal')" class="glass-morphism-dark flex-1 py-3 rounded-lg text-white font-medium">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Payment Modal -->
    <div id="addPaymentModal" class="payment-modal">
        <div class="payment-modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">إضافة دفع جديد</h3>
                <button onclick="closePaymentModal('addPaymentModal')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="addPaymentForm" class="space-y-4">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">المستخدم</label>
                    <select name="user_id" class="select-glass w-full px-4 py-3 rounded-lg text-white" required>
                        <option value="">اختر المستخدم</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">المبلغ</label>
                    <input type="number" name="amount" step="0.01" required class="input-glass w-full px-4 py-3 rounded-lg text-white">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">طريقة الدفع</label>
                    <select name="payment_method" class="select-glass w-full px-4 py-3 rounded-lg text-white">
                        <option value="bank_transfer">تحويل بنكي</option>
                        <option value="instapay">انستا باي</option>
                        <option value="vodafone_cash">فودافون كاش</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات</label>
                    <textarea name="notes" rows="3" class="input-glass w-full px-4 py-3 rounded-lg text-white"></textarea>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <button type="submit" class="btn-primary flex-1 py-3 rounded-lg text-white font-medium">
                        إضافة الدفع
                    </button>
                    <button type="button" onclick="closePaymentModal('addPaymentModal')" class="glass-morphism-dark flex-1 py-3 rounded-lg text-white font-medium">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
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
            event.target.classList.add('active');
        }

        // Logout function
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

        // Toggle notifications (placeholder)
        function toggleNotifications() {
            alert('الإشعارات قيد التطوير');
        }

        // Add floating animation to shapes
        document.addEventListener('DOMContentLoaded', function() {
            const shapes = document.querySelectorAll('.floating-shape');
            shapes.forEach((shape, index) => {
                shape.style.animationDelay = `${index * 2}s`;
            });
        });

        // Book class function
        function bookClass(className, classDate, classTime, amount) {
            // Redirect to payment page with booking details
            const params = new URLSearchParams({
                class_name: className,
                class_date: classDate,
                class_time: classTime,
                amount: amount
            });
            
            window.location.href = `/payment/checkout?${params.toString()}`;
        }

        // Initialize first section as active
        document.addEventListener('DOMContentLoaded', function() {
            // Show the overview section by default
            const overviewSection = document.getElementById('overview');
            if (overviewSection) {
                overviewSection.classList.add('active');
            }
            
            // Set the first sidebar link as active
            const firstSidebarLink = document.querySelector('.sidebar-link');
            if (firstSidebarLink) {
                firstSidebarLink.classList.add('active');
            }
        });

        // Show payment management section
        function showPaymentManagement() {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Remove active class from all sidebar links
            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Show payment management section
            document.getElementById('payment-management').classList.add('active');
        }

        // Show add payment modal
        function showAddPaymentModal() {
            document.getElementById('addPaymentModal').classList.add('show');
        }

        // Edit payment function
        function editPayment(paymentId, amount, paymentMethod, notes) {
            document.getElementById('editPaymentId').value = paymentId;
            document.querySelector('#editPaymentForm input[name="amount"]').value = amount;
            document.querySelector('#editPaymentForm select[name="payment_method"]').value = paymentMethod;
            document.querySelector('#editPaymentForm textarea[name="notes"]').value = notes;
            document.getElementById('editPaymentModal').classList.add('show');
        }

        // Close payment modal
        function closePaymentModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        // Load theme settings on page load
        window.addEventListener('load', function() {
            const savedTheme = localStorage.getItem('themeSettings');
            if (savedTheme) {
                const theme = JSON.parse(savedTheme);
                applyTheme(theme.primaryColor, theme.secondaryColor, theme.backgroundColor, theme.backgroundType);
            }
            
            // Load announcement
            loadAnnouncement();
        });

        // Load announcement from server
        function loadAnnouncement() {
            fetch('/admin/announcement')
                .then(response => response.json())
                .then(data => {
                    if (data.announcement && data.announcement.status === 'active') {
                        showAnnouncement(data.announcement);
                    }
                })
                .catch(error => console.error('Error loading announcement:', error));
        }

        // Show announcement
        function showAnnouncement(announcement) {
            const announcementDiv = document.createElement('div');
            announcementDiv.className = `announcement-bar announcement-${announcement.type}`;
            announcementDiv.innerHTML = `
                <div class="container mx-auto px-4 py-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-${getAnnouncementIcon(announcement.type)} ml-3"></i>
                            <div>
                                <strong>${announcement.title}</strong>
                                <p class="text-sm mt-1">${announcement.text}</p>
                            </div>
                        </div>
                        <button onclick="closeAnnouncement(this)" class="text-white hover:text-gray-200">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            
            // Insert at the top of the body
            document.body.insertBefore(announcementDiv, document.body.firstChild);
            
            // Auto-hide after duration (in hours)
            const durationMs = announcement.duration * 60 * 60 * 1000;
            setTimeout(() => {
                if (announcementDiv.parentNode) {
                    announcementDiv.remove();
                }
            }, durationMs);
        }

        // Get announcement icon based on type
        function getAnnouncementIcon(type) {
            const icons = {
                info: 'info-circle',
                warning: 'exclamation-triangle',
                success: 'check-circle',
                error: 'times-circle'
            };
            return icons[type] || 'info-circle';
        }

        // Close announcement
        function closeAnnouncement(button) {
            const announcementBar = button.closest('.announcement-bar');
            if (announcementBar) {
                announcementBar.remove();
            }
        }

        // Handle edit payment form submission
        document.getElementById('editPaymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const paymentId = formData.get('payment_id');
            
            fetch(`/admin/edit-payment/${paymentId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم تحديث بيانات الدفع بنجاح');
                    closePaymentModal('editPaymentModal');
                    location.reload();
                } else {
                    alert('حدث خطأ: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        });

        // Handle add payment form submission
        document.getElementById('addPaymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('/admin/add-payment', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم إضافة الدفع بنجاح');
                    closePaymentModal('addPaymentModal');
                    location.reload();
                } else {
                    alert('حدث خطأ: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        });

        // Close modal when clicking outside
        document.querySelectorAll('.payment-modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });

        // Approve subscription request
        function approveSubscription(subId) {
            if (!confirm('هل أنت متأكد من قبول طلب الاشتراك هذا؟')) {
                return;
            }

            fetch(`/admin/subscriptions/approve/${subId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم الموافقة على طلب الاشتراك بنجاح');
                    const row = document.querySelector(`tr[data-sub-id="${subId}"]`);
                    if (row) row.remove();
                    location.reload();
                } else {
                    alert('حدث خطأ: ' + (data.message || 'يرجى المحاولة مرة أخرى'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        }

        // Reject subscription request
        function rejectSubscription(subId) {
            if (!confirm('هل أنت متأكد من رفض طلب الاشتراك هذا؟')) {
                return;
            }

            fetch(`/admin/subscriptions/reject/${subId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم رفض طلب الاشتراك');
                    const row = document.querySelector(`tr[data-sub-id="${subId}"]`);
                    if (row) row.remove();
                    location.reload();
                } else {
                    alert('حدث خطأ: ' + (data.message || 'يرجى المحاولة مرة أخرى'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        }

        // Simulate real-time updates
        setInterval(() => {
            // Update stats or notifications here
            console.log('Updating dashboard...');
        }, 30000);
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

