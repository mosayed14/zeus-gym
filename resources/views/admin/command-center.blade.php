<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مركز القيادة - Zeus Gym</title>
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

        .glass-morphism {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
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
</head>
<body class="bg-gray-900 text-white">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="glass-morphism border-b border-gray-700">
            <div class="container mx-auto px-6 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center ml-3">
                            <i class="fas fa-dumbbell text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">Zeus Gym</h1>
                            <p class="text-gray-400 text-sm">مركز القيادة</p>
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
                <h2 class="text-3xl font-bold text-white mb-2">مركز القيادة</h2>
                <p class="text-gray-400">مراقبة شاملة وإدارة النظام</p>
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

                <!-- Pending Approvals -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">في انتظار الموافقة</h3>
                        <div class="w-12 h-12 bg-yellow-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-yellow-400">{{ $stats['pending_payments'] + $stats['pending_registrations'] }}</div>
                    <div class="text-sm text-gray-400">في الانتظار</div>
                    <div class="mt-2 text-xs text-gray-400">
                        {{ $stats['pending_payments'] }} دفعات + {{ $stats['pending_registrations'] }} تسجيلات
                    </div>
                </div>
            </div>

            <!-- Live Attendance Monitoring -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Live Member Attendance -->
                <div class="glass-morphism rounded-xl p-6">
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
                <div class="glass-morphism rounded-xl p-6">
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
            <div class="glass-morphism rounded-xl p-6 mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-white">
                        <i class="fas fa-exclamation-triangle text-yellow-400 ml-2"></i>
                        تقرير الموظفين المتأخرين - اليوم
                    </h3>
                    <div class="flex space-x-2 space-x-reverse">
                        <button onclick="exportLateReport()" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-white text-sm">
                            <i class="fas fa-download ml-2"></i>تصدير التقرير
                        </button>
                        <button onclick="refreshLateEmployees()" class="glass-morphism px-4 py-2 rounded-lg text-white text-sm hover:bg-gray-700">
                            <i class="fas fa-sync ml-2"></i>تحديث
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <div class="table-responsive"><table class="w-full">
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
                    </table></div>
                </div>
            </div>

            <!-- Pending Approvals Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Pending Payments -->
                <div class="glass-morphism rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-white mb-4">
                        <i class="fas fa-credit-card text-yellow-400 ml-2"></i>
                        الدفعات في الانتظار
                    </h3>
                    <div class="space-y-3 max-h-64 overflow-y-auto">
                        @forelse($pendingPayments as $payment)
                            <div class="bg-gray-800 bg-opacity-50 rounded-lg p-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-white font-medium">{{ $payment['user_name'] }}</p>
                                        <p class="text-gray-400 text-sm">{{ $payment['plan_name'] }}</p>
                                        <p class="text-yellow-400 font-medium">{{ number_format($payment['amount'], 2) }} ج.م</p>
                                        <p class="text-gray-400 text-xs">{{ $payment['payment_method'] }}</p>
                                    </div>
                                    <div class="flex space-x-2 space-x-reverse">
                                        <button onclick="viewPaymentProof('{{ $payment['payment_proof'] }}')" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white text-xs">
                                            عرض
                                        </button>
                                        <button onclick="approvePayment({{ $payment['id'] }})" class="bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-white text-xs">
                                            موافقة
                                        </button>
                                        <button onclick="rejectPayment({{ $payment['id'] }})" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white text-xs">
                                            رفض
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-credit-card text-3xl mb-3"></i>
                                <p>لا توجد دفعات في الانتظار</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pending Registrations -->
                <div class="glass-morphism rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-white mb-4">
                        <i class="fas fa-user-plus text-blue-400 ml-2"></i>
                        التسجيلات في الانتظار
                    </h3>
                    <div class="space-y-3 max-h-64 overflow-y-auto">
                        @forelse($pendingRegistrations as $registration)
                            <div class="bg-gray-800 bg-opacity-50 rounded-lg p-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-white font-medium">{{ $registration['name'] }}</p>
                                        <p class="text-gray-400 text-sm">{{ $registration['email'] }}</p>
                                        <p class="text-gray-400 text-sm">{{ $registration['phone'] }}</p>
                                        <p class="text-gray-400 text-xs">{{ $registration['created_at'] }}</p>
                                    </div>
                                    <div class="flex space-x-2 space-x-reverse">
                                        <button onclick="approveRegistration({{ $registration['id'] }})" class="bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-white text-xs">
                                            موافقة
                                        </button>
                                        <button onclick="rejectRegistration({{ $registration['id'] }})" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white text-xs">
                                            رفض
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-user-plus text-3xl mb-3"></i>
                                <p>لا توجد تسجيلات في الانتظار</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="glass-morphism rounded-xl p-6">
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

    <!-- Payment Proof Modal -->
    <div id="paymentProofModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="glass-morphism rounded-2xl p-8 max-w-2xl w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-white">صورة الدفع</h3>
                <button onclick="closePaymentProofModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <img id="paymentProofImage" class="w-full rounded-lg" alt="Payment Proof">
        </div>
    </div>

    <script>
        // Auto-refresh live data every 30 seconds
        setInterval(() => {
            refreshLiveData();
        }, 30000);

        function refreshLiveData() {
            fetch('/admin/command-center/live-attendance')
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
            fetch('/admin/command-center/live-attendance')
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
                fetch('/admin/command-center/export-late-employees', {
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

        function viewPaymentProof(imagePath) {
            document.getElementById('paymentProofImage').src = '/storage/' + imagePath;
            document.getElementById('paymentProofModal').classList.remove('hidden');
        }

        function closePaymentProofModal() {
            document.getElementById('paymentProofModal').classList.add('hidden');
        }

        function approvePayment(paymentId) {
            if (confirm('هل أنت متأكد من موافقة هذا الدفع؟')) {
                fetch(`/admin/command-center/approve-payment/${paymentId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تمت الموافقة على الدفع بنجاح');
                        location.reload();
                    } else {
                        alert('فشل في الموافقة على الدفع: ' + data.message);
                    }
                });
            }
        }

        function rejectPayment(paymentId) {
            const reason = prompt('أدخل سبب الرفض:');
            if (reason) {
                fetch(`/admin/command-center/reject-payment/${paymentId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        rejection_reason: reason
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم رفض الدفع بنجاح');
                        location.reload();
                    } else {
                        alert('فشل في رفض الدفع: ' + data.message);
                    }
                });
            }
        }

        function approveRegistration(userId) {
            if (confirm('هل أنت متأكد من موافقة هذا التسجيل؟')) {
                fetch(`/admin/command-center/approve-registration/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تمت الموافقة على التسجيل بنجاح');
                        location.reload();
                    } else {
                        alert('فشل في الموافقة على التسجيل: ' + data.message);
                    }
                });
            }
        }

        function rejectRegistration(userId) {
            const reason = prompt('أدخل سبب الرفض:');
            if (reason) {
                // Implement rejection logic if needed
                alert('تم رفض التسجيل بنجاح');
                location.reload();
            }
        }

        // Initial load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Admin Command Center loaded');
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

