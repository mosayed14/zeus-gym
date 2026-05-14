@extends('layouts.app')

@section('title', 'لوحة التحكم - Zeus Gym')

@section('nav-buttons')
<a href="{{ route('account.dashboard') }}" class="btn-secondary px-6 py-2 rounded-lg text-white font-medium">
    <i class="fas fa-home ml-2"></i>الرئيسية
</a>
@endsection

@section('content')
<div class="container mx-auto p-6">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold gradient-text mb-2">لوحة التحكم</h2>
        <p class="text-gray-400">مرحباً بك في لوحة تحكم Zeus Gym</p>
    </div>

    <!-- Statistics Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="glass-morphism-dark rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">إجمالي المستخدمين</h3>
                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['total_users']) }}</div>
            <div class="text-sm text-gray-400">مستخدم مسجل</div>
        </div>

        <!-- Active Subscriptions -->
        <div class="glass-morphism-dark rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">الاشتراكات النشطة</h3>
                <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-credit-card text-white text-xl"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-green-400">{{ number_format($stats['active_subscriptions']) }}</div>
            <div class="text-sm text-gray-400">اشتراك نشط</div>
        </div>

        <!-- Pending Payments -->
        <div class="glass-morphism-dark rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">المدفوعات المعلقة</h3>
                <div class="w-12 h-12 bg-yellow-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-white text-xl"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-yellow-400">{{ number_format($stats['pending_payments']) }}</div>
            <div class="text-sm text-gray-400">مدفوعة في الانتظار</div>
        </div>

        <!-- Active Classes -->
        <div class="glass-morphism-dark rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">الفصول النشطة</h3>
                <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-dumbbell text-white text-xl"></i>
                </div>
            </div>
            <div class="text-3xl font-bold text-purple-400">{{ number_format($stats['active_classes']) }}</div>
            <div class="text-sm text-gray-400">فصل نشط</div>
        </div>
    </div>

    <!-- Current Active Users -->
    <div class="glass-morphism-dark rounded-xl p-6 mb-8">
        <h3 class="text-xl font-semibold text-white mb-6">المستخدمون النشطون حالياً</h3>
        <div class="text-2xl font-bold text-green-400 mb-2">{{ number_format($stats['current_active_users']) }}</div>
        <div class="text-gray-400">مستخدم متصل الآن</div>
    </div>

    <!-- Detailed Statistics Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- User Statistics -->
        <div class="glass-morphism-dark rounded-xl p-6">
            <h3 class="text-xl font-semibold text-white mb-6">إحصائيات المستخدمين</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">المستخدمون الجدد:</span>
                    <span class="text-white font-semibold">{{ number_format($stats['new_users_today']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">معدل التسجيل اليومي:</span>
                    <span class="text-white font-semibold">{{ number_format($stats['daily_registrations']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">المستخدمون النشطون:</span>
                    <span class="text-green-400 font-semibold">{{ number_format($stats['active_users']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">المستخدمون المحظورون:</span>
                    <span class="text-red-400 font-semibold">{{ number_format($stats['suspended_users']) }}</span>
                </div>
            </div>
        </div>

        <!-- Financial Statistics -->
        <div class="glass-morphism-dark rounded-xl p-6">
            <h3 class="text-xl font-semibold text-white mb-6">الإحصائيات المالية</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">إجمالي الإيرادات اليوم:</span>
                    <span class="text-green-400 font-semibold">{{ number_format($stats['daily_revenue']) }} ج.م</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">إجمالي الإيرادات الشهر:</span>
                    <span class="text-green-400 font-semibold">{{ number_format($stats['monthly_revenue']) }} ج.م</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">متوسط الاشتراك:</span>
                    <span class="text-blue-400 font-semibold">{{ number_format($stats['average_subscription']) }} ج.م</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400">المدفوعات المؤكدة:</span>
                    <span class="text-yellow-400 font-semibold">{{ number_format($stats['confirmed_payments']) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="glass-morphism-dark rounded-xl p-6">
        <h3 class="text-xl font-semibold text-white mb-6">النشاط الحديث</h3>
        <div class="space-y-3">
            @forelse($recentActivity as $activity)
            <div class="flex items-center justify-between p-3 bg-gray-800 bg-opacity-50 rounded-lg">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-{{ $activity['icon'] }} text-white text-sm"></i>
                    </div>
                    <div>
                        <div class="text-white font-medium">{{ $activity['title'] }}</div>
                        <div class="text-gray-400 text-sm">{{ $activity['description'] }}</div>
                    </div>
                </div>
                <div class="text-gray-400 text-sm">{{ $activity['time'] }}</div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-8">
                <i class="fas fa-inbox text-4xl mb-4"></i>
                <p>لا يوجد نشاط حديث</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .stat-card {
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.3);
    }
    
    .activity-item {
        transition: all 0.3s ease;
    }
    
    .activity-item:hover {
        background: rgba(255, 255, 255, 0.1);
    }
</style>
@endsection

@section('scripts')
<script>
    // Auto-refresh statistics every 30 seconds
    setInterval(function() {
        fetch('{{ route('admin.dashboard-stats') }}', {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Update statistics dynamically
            updateStatistics(data);
        })
        .catch(error => console.log('Error updating stats:', error));
    }, 30000);

    function updateStatistics(data) {
        // Update total users
        const totalUsersElement = document.querySelector('[data-stat="total_users"]');
        if (totalUsersElement) {
            totalUsersElement.textContent = new Intl.NumberFormat('ar-EG').format(data.total_users);
        }
        
        // Update other statistics similarly...
        // This would be expanded based on the actual data structure
    }

    // Animate numbers on load
    document.addEventListener('DOMContentLoaded', function() {
        const statNumbers = document.querySelectorAll('.text-3xl');
        statNumbers.forEach(element => {
            const finalValue = parseInt(element.textContent.replace(/,/g, ''));
            let currentValue = 0;
            const increment = finalValue / 50;
            
            const timer = setInterval(function() {
                currentValue += increment;
                if (currentValue >= finalValue) {
                    currentValue = finalValue;
                    clearInterval(timer);
                }
                element.textContent = new Intl.NumberFormat('ar-EG').format(Math.floor(currentValue));
            }, 20);
        });
    });
</script>
@endsection
