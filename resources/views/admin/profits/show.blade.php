<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقارير الأرباح - Zeus Gym</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
        }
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
            transform: translateY(-2px);
        }
        .profit-positive { color: #22c55e; }
        .profit-negative { color: #ef4444; }
    </style>
</head>
<body class="p-4 sm:p-8">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold gradient-text mb-2">تقارير الأرباح</h2>
                <p class="text-gray-400">تحليل الإيرادات والمصروفات والأرباح</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="px-4 py-2 rounded-lg text-gray-400 hover:text-white border border-gray-700 text-sm">
                    <i class="fas fa-globe ml-2"></i>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
                </a>
                <form action="{{ route('admin.profits.logout') }}" method="POST">
                    @csrf
                    <button class="px-4 py-2 rounded-lg text-gray-400 hover:text-white border border-gray-700 text-sm">
                        <i class="fas fa-lock ml-2"></i>قفل
                    </button>
                </form>
                <a href="{{ route('admin.control-panel') }}" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                    <i class="fas fa-arrow-right ml-2"></i>العودة
                </a>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('admin.profits.show') }}" class="glass-card rounded-xl p-4 mb-8">
            <div class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-gray-400 text-sm mb-1">الشهر</label>
                    <select name="month" class="bg-gray-800 bg-opacity-50 border border-gray-700 text-white rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none">
                        @foreach($months as $num => $name)
                            <option value="{{ $num }}" {{ $num == $selectedMonth ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-1">السنة</label>
                    <select name="year" class="bg-gray-800 bg-opacity-50 border border-gray-700 text-white rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none">
                        @for($y = $currentYear - 5; $y <= $currentYear; $y++)
                            <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <button type="submit" class="btn-primary px-6 py-2 rounded-lg text-white">
                    <i class="fas fa-search ml-2"></i>عرض التقرير
                </button>
                <a href="{{ route('admin.profits.show') }}" class="px-4 py-2 rounded-lg text-gray-400 hover:text-white border border-gray-700 text-sm">
                    <i class="fas fa-redo ml-2"></i>إعادة تعيين
                </a>
            </div>
        </form>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-gray-400 text-sm">إجمالي الإيرادات (شهري)</h3>
                    <div class="w-10 h-10 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-up text-green-400"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold text-green-400">{{ number_format($totalMonthlyRevenue, 2) }} ج.م</div>
            </div>
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-gray-400 text-sm">إجمالي المصروفات (شهري)</h3>
                    <div class="w-10 h-10 bg-red-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-red-400"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold text-red-400">{{ number_format($monthlyExpenses, 2) }} ج.م</div>
            </div>
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-gray-400 text-sm">الرواتب (شهري)</h3>
                    <div class="w-10 h-10 bg-yellow-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-yellow-400"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold text-yellow-400">{{ number_format($netSalaries, 2) }} ج.م</div>
                <div class="text-xs text-gray-500">{{ $activeStaffCount }} موظف × {{ number_format($averageSalary) }} ج.م</div>
            </div>
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-gray-400 text-sm">صافي الربح (شهري)</h3>
                    <div class="w-10 h-10 {{ $monthlyProfit >= 0 ? 'bg-green-500 bg-opacity-20' : 'bg-red-500 bg-opacity-20' }} rounded-lg flex items-center justify-center">
                        <i class="fas fa-wallet {{ $monthlyProfit >= 0 ? 'text-green-400' : 'text-red-400' }}"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold {{ $monthlyProfit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                    {{ number_format($monthlyProfit, 2) }} ج.م
                </div>
            </div>
        </div>

        <!-- Detailed Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Revenue Breakdown -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-semibold text-white mb-6">تفاصيل الإيرادات</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">مدفوعات معتمدة (شهري)</span>
                        <span class="text-green-400 font-semibold">{{ number_format($monthlyRevenue, 2) }} ج.م</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">اشتراكات نشطة (شهري)</span>
                        <span class="text-green-400 font-semibold">{{ number_format($monthlySubscriptionRevenue, 2) }} ج.م</span>
                    </div>
                    <div class="border-t border-gray-700 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-white font-medium">الإجمالي</span>
                            <span class="text-green-400 font-bold text-lg">{{ number_format($totalMonthlyRevenue, 2) }} ج.م</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-700 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">إجمالي الإيرادات السنوية</span>
                            <span class="text-blue-400 font-semibold">{{ number_format($totalYearlyRevenue, 2) }} ج.م</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expenses Breakdown -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-semibold text-white mb-6">تفاصيل المصروفات والرواتب</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">مصروفات الشهر</span>
                        <span class="text-red-400 font-semibold">{{ number_format($monthlyExpenses, 2) }} ج.م</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">مصروفات السنة</span>
                        <span class="text-red-400 font-semibold">{{ number_format($yearlyExpenses, 2) }} ج.م</span>
                    </div>
                    <div class="border-t border-gray-700 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">إجمالي الرواتب (شهري)</span>
                            <span class="text-yellow-400 font-semibold">{{ number_format($monthlySalaries, 2) }} ج.م</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">خصومات التأخير</span>
                        <span class="text-green-400 font-semibold">- {{ number_format($monthlyLateDeductions, 2) }} ج.م</span>
                    </div>
                    <div class="border-t border-gray-700 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-white font-medium">صافي الرواتب</span>
                            <span class="text-yellow-400 font-bold text-lg">{{ number_format($netSalaries, 2) }} ج.م</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profit Summary -->
        <div class="glass-card rounded-xl p-6 mb-8">
            <h3 class="text-xl font-semibold text-white mb-6">ملخص الأرباح</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-800 bg-opacity-50 rounded-xl p-6 text-center">
                    <p class="text-gray-400 mb-2">صافي الربح الشهري</p>
                    <p class="text-4xl font-bold {{ $monthlyProfit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                        {{ number_format($monthlyProfit, 2) }} ج.م
                    </p>
                    <p class="text-gray-500 text-sm mt-2">
                        {{ $monthlyProfit >= 0 ? 'ربح إيجابي' : 'خسارة' }}
                    </p>
                </div>
                <div class="bg-gray-800 bg-opacity-50 rounded-xl p-6 text-center">
                    <p class="text-gray-400 mb-2">صافي الربح السنوي</p>
                    <p class="text-4xl font-bold {{ $yearlyProfit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                        {{ number_format($yearlyProfit, 2) }} ج.م
                    </p>
                </div>
            </div>
        </div>

        <!-- Profit Chart -->
        <div class="glass-card rounded-xl p-6">
            <h3 class="text-xl font-semibold text-white mb-6">تحليل الأرباح الشهرية (آخر 12 شهر)</h3>
            <div style="height: 400px;">
                <canvas id="profitChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        const breakdown = @json($monthlyBreakdown);
        const labels = breakdown.map(b => b.month);
        const revenueData = breakdown.map(b => b.revenue);
        const expensesData = breakdown.map(b => b.expenses);
        const salariesData = breakdown.map(b => b.salaries);
        const profitData = breakdown.map(b => b.profit);

        new Chart(document.getElementById('profitChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'الإيرادات',
                        data: revenueData,
                        backgroundColor: 'rgba(34, 197, 94, 0.6)',
                        borderColor: '#22c55e',
                        borderWidth: 1
                    },
                    {
                        label: 'المصروفات',
                        data: expensesData,
                        backgroundColor: 'rgba(239, 68, 68, 0.6)',
                        borderColor: '#ef4444',
                        borderWidth: 1
                    },
                    {
                        label: 'الرواتب',
                        data: salariesData,
                        backgroundColor: 'rgba(251, 191, 36, 0.6)',
                        borderColor: '#fbbf24',
                        borderWidth: 1
                    },
                    {
                        label: 'صافي الربح',
                        data: profitData,
                        type: 'line',
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: { color: 'white' }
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
    </script>
</body>
</html>
