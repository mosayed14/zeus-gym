@extends('layouts.app')

@section('title', 'نظرة عامة - Zeus Gym')


@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
    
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
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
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

    .live-indicator {
        width: 8px;
        height: 8px;
        background: #22c55e;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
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
</style>
@endsection

@section('content')
    <div class="min-h-screen">
        <!-- Header -->
        <header class="glass-morphism-dark border-b border-gray-700">
            <div class="container mx-auto px-6 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center ml-3">
                            <i class="fas fa-dumbbell text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">Zeus Gym</h1>
                            <p class="text-gray-400 text-sm">نظرة عامة للمدير</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <div class="flex items-center">
                            <div class="live-indicator ml-2"></div>
                            <span class="text-sm text-gray-400">مباشر</span>
                        </div>
                        <div class="text-sm text-gray-400">
                            {{ now()->format('Y-m-d H:i:s') }}
                        </div>
                        <a href="{{ route('logout') }}" class="text-red-400 hover:text-red-300">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold gradient-text mb-2">نظرة عامة</h2>
                <p class="text-gray-400">مراقبة مباشرة للحضور والأنشطة</p>
            </div>

            <!-- Quick Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Members -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">إجمالي الأعضاء</h3>
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['total_members']) }}</div>
                    <div class="text-sm text-gray-400">عضو مسجل</div>
                    <div class="mt-2 text-xs text-green-400">
                        {{ $stats['active_members'] }} نشط
                    </div>
                </div>

                <!-- Total Staff -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">إجمالي الموظفين</h3>
                        <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-tie text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-purple-400">{{ number_format($stats['total_staff']) }}</div>
                    <div class="text-sm text-gray-400">موظف مسجل</div>
                    <div class="mt-2 text-xs text-green-400">
                        {{ $stats['active_staff'] }} نشط
                    </div>
                </div>

                <!-- Today's Attendance -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">الحضور اليوم</h3>
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-check text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-green-400">{{ $stats['members_today'] + $stats['staff_today'] }}</div>
                    <div class="text-sm text-gray-400">حضور اليوم</div>
                    <div class="mt-2 text-xs text-gray-400">
                        {{ $stats['members_today'] }} أعضاء + {{ $stats['staff_today'] }} موظفين
                    </div>
                </div>

                <!-- Late Employees -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">الموظفين المتأخرين</h3>
                        <div class="w-12 h-12 bg-yellow-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-yellow-400">{{ $stats['late_today'] }}</div>
                    <div class="text-sm text-gray-400">متأخر اليوم</div>
                    <div class="mt-2 text-xs text-red-400">
                        {{ number_format($stats['total_deductions_today'], 2) }} ج.م خصومات
                    </div>
                </div>
            </div>

            <!-- Live Attendance Monitoring -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Live Member Attendance -->
                <div class="glass-morphism-dark rounded-xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-white flex items-center">
                            <div class="live-indicator ml-2"></div>
                            حضور الأعضاء المباشر
                        </h3>
                        <span class="badge-status px-3 py-1 rounded-full text-xs">
                            {{ count($liveMemberAttendance) }} حالياً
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
                                    <span class="badge-{{ $member['subscription_status'] === 'نشط' ? 'status' : 'warning' }} px-2 py-1 rounded-full text-xs">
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
                            <div class="live-indicator ml-2"></div>
                            حضور الموظفين المباشر
                        </h3>
                        <span class="badge-status px-3 py-1 rounded-full text-xs">
                            {{ count($liveStaffAttendance) }} حالياً
                        </span>
                    </div>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @forelse($liveStaffAttendance as $staff)
                            <div class="bg-gray-800 bg-opacity-50 rounded-lg p-3 flex justify-between items-center">
                                <div>
                                    <p class="text-white font-medium">{{ $staff['user_name'] }}</p>
                                    <p class="text-gray-400 text-sm">رقم موظف: {{ $staff['employee_id'] }}</p>
                                    <p class="text-gray-400 text-sm">حضور: {{ $staff['check_in_time'] }}</p>
                                </div>
                                <div class="text-left">
                                    @if($staff['delay_minutes'] > 0)
                                        <span class="badge-warning px-2 py-1 rounded-full text-xs">
                                            متأخر {{ $staff['delay_minutes'] }} دقيقة
                                        </span>
                                    @else
                                        <span class="badge-status px-2 py-1 rounded-full text-xs">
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
                        تقرير الموظفين المتأخرين - اليوم
                    </h3>
                    <div class="flex space-x-2 space-x-reverse">
                        <button onclick="exportLateReport()" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                            <i class="fas fa-download ml-2"></i>تصدير التقرير
                        </button>
                        <button onclick="refreshLateEmployees()" class="glass-morphism px-4 py-2 rounded-lg text-white text-sm hover:bg-gray-700">
                            <i class="fas fa-sync ml-2"></i>تحديث
                        </button>
                    </div>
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
                                <i class="{{ $activity['icon'] }} {{ $activity['color'] }} ml-3"></i>
                                <div>
                                    <p class="text-white text-sm">{{ $activity['description'] }}</p>
                                    <p class="text-gray-400 text-xs">{{ $activity['time'] }}</p>
                                </div>
                            </div>
                            <span class="text-gray-400 text-xs">{{ $activity['type'] === 'member_checkin' ? 'عضو' : 'موظف' }}</span>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-history text-3xl mb-3"></i>
                            <p>لا توجد أنشطة حديثة</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>

    <script>
        // Auto-refresh live data every 30 seconds
        setInterval(() => {
            refreshLiveData();
        }, 30000);

        function refreshLiveData() {
            fetch('/admin/overview/live-attendance')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update live member attendance
                        updateMemberAttendance(data.data.members);
                        // Update live staff attendance  
                        updateStaffAttendance(data.data.staff);
                        // Update late employees
                        updateLateEmployees(data.data.late_employees);
                    }
                })
                .catch(error => {
                    console.error('Error refreshing live data:', error);
                });
        }

        function updateMemberAttendance(members) {
            // This would update the member attendance section
            console.log('Updated member attendance:', members);
        }

        function updateStaffAttendance(staff) {
            // This would update the staff attendance section
            console.log('Updated staff attendance:', staff);
        }

        function updateLateEmployees(lateEmployees) {
            // This would update the late employees section
            console.log('Updated late employees:', lateEmployees);
        }

        function refreshLateEmployees() {
            fetch('/admin/overview/live-attendance')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateLateEmployees(data.data.late_employees);
                        location.reload(); // Simple refresh for now
                    }
                });
        }

        function exportLateReport() {
            const startDate = prompt('أدخل تاريخ البداية (YYYY-MM-DD):', '{{ now()->format("Y-m-d") }}');
            const endDate = prompt('أدخل تاريخ النهاية (YYYY-MM-DD):', '{{ now()->format("Y-m-d") }}');
            
            if (startDate && endDate) {
                fetch('/admin/overview/export-late-employees', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        start_date: startDate,
                        end_date: endDate
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Create CSV and download
                        const csv = convertToCSV(data.data);
                        downloadCSV(csv, 'late-employees-report.csv');
                    }
                });
            }
        }

        function convertToCSV(data) {
            const headers = ['Date', 'Employee Name', 'Employee ID', 'Phone', 'Scheduled Start', 'Actual Check-in', 'Delay Minutes', 'Deduction Amount'];
            const rows = data.map(row => [
                row.date,
                row.employee_name,
                row.employee_id,
                row.phone,
                row.scheduled_start,
                row.actual_checkin,
                row.delay_minutes,
                row.deduction_amount
            ]);
            
            return [headers, ...rows].map(row => row.join(',')).join('\n');
        }

        function downloadCSV(csv, filename) {
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', filename);
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        // Initial load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Admin Overview loaded');
        });
    </script>
</body>
</html>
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
            @forelse($recentActivities as $activity)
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

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
        <a href="{{ route('admin.users') }}" class="glass-morphism-dark rounded-xl p-6 block hover:scale-105 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">إدارة المستخدمين</h3>
                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-users-cog text-white text-xl"></i>
                </div>
            </div>
            <div class="text-sm text-gray-400">إدارة ومراجعة المستخدمين</div>
        </a>

        <a href="{{ route('payment.requests') }}" class="glass-morphism-dark rounded-xl p-6 block hover:scale-105 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">المدفوعات</h3>
                <div class="w-12 h-12 bg-yellow-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-credit-card text-white text-xl"></i>
                </div>
            </div>
            <div class="text-sm text-gray-400">مراجعة طلبات الدفع</div>
        </a>

        <a href="{{ route('admin.classes') }}" class="glass-morphism-dark rounded-xl p-6 block hover:scale-105 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">الفصول التدريبية</h3>
                <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-dumbbell text-white text-xl"></i>
                </div>
            </div>
            <div class="text-sm text-gray-400">إدارة الفصول والجداول</div>
        </a>

        <a href="{{ route('training-videos.manage') }}" class="glass-morphism-dark rounded-xl p-6 block hover:scale-105 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">فيديوهات التدريب</h3>
                <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-video text-white text-xl"></i>
                </div>
            </div>
            <div class="text-sm text-gray-400">إدارة الفيديوهات</div>
        </a>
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

    .quick-action-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .quick-action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.3);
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
            const totalUsersEl = document.querySelector('[data-stat="total_users"]');
            const activeUsersEl = document.querySelector('[data-stat="active_users"]');
            const newUsersEl = document.querySelector('[data-stat="new_users_today"]');
            const subscriptionsEl = document.querySelector('[data-stat="active_subscriptions"]');
            const paymentsEl = document.querySelector('[data-stat="pending_payments"]');
            
            if (totalUsersEl) totalUsersEl.textContent = data.total_users.toLocaleString();
            if (activeUsersEl) activeUsersEl.textContent = data.active_users.toLocaleString();
            if (newUsersEl) newUsersEl.textContent = data.new_users_today.toLocaleString();
            if (subscriptionsEl) subscriptionsEl.textContent = data.active_subscriptions.toLocaleString();
            if (paymentsEl) paymentsEl.textContent = data.pending_payments.toLocaleString();
        })
        .catch(error => {
            console.error('Error refreshing stats:', error);
        });
    }, 30000);
</script>
@endsection
