<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>سجل دفع المشتركين - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        body { font-family: 'Tajawal', sans-serif; background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%); min-height: 100vh; }
        .glass-morphism-dark { background: rgba(0, 0, 0, 0.3); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5); }
        .gradient-text { background: linear-gradient(135deg, #3b82f6, #1e40af, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .btn-primary { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); }
        .status-badge { padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 500; }
        .status-approved { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.3); }
        .status-pending { background: rgba(251, 191, 36, 0.1); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
        .status-rejected { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
        .select-glass { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); }
        .pagination { display: flex; gap: 0.5rem; justify-content: center; margin-top: 1.5rem; }
        .pagination a, .pagination span { padding: 0.5rem 1rem; border-radius: 0.5rem; background: rgba(255,255,255,0.05); color: #d1d5db; }
        .pagination .active span { background: #3b82f6; color: white; }
    </style>
</head>
<body>
    <nav class="glass-morphism-dark p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 space-x-reverse">
                <i class="fas fa-dumbbell text-blue-500 text-2xl"></i>
                <h1 class="text-2xl font-bold gradient-text">Zeus Gym</h1>
            </div>
            <div class="flex space-x-6 space-x-reverse">
                <a href="{{ url('/admin/control-panel') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-arrow-left ml-2"></i>العودة للوحة التحكم
                </a>
                <a href="{{ url('/account') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-user ml-2"></i>الحساب
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <div class="mb-8">
            <h2 class="text-3xl font-bold gradient-text mb-2">سجل دفع المشتركين</h2>
            <p class="text-gray-400">جميع مدفوعات الاشتراكات المسجلة في النظام</p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-blue-400 mb-2">{{ number_format($stats['total']) }}</div>
                <p class="text-gray-400">إجمالي المدفوعات</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-green-400 mb-2">{{ number_format($stats['total_amount'], 2) }} ج.م</div>
                <p class="text-gray-400">إجمالي المبالغ</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-yellow-400 mb-2">{{ number_format($stats['today_amount'], 2) }} ج.م</div>
                <p class="text-gray-400">مدفوعات اليوم</p>
            </div>
        </div>

        <!-- Search & Filters -->
        <div class="glass-morphism-dark rounded-xl p-6 mb-8">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث باسم المشترك أو رقم الهاتف..." class="select-glass w-full px-4 py-3 rounded-lg text-white">
                </div>
                <div>
                    <select name="payment_method" class="select-glass w-full px-4 py-3 rounded-lg text-white">
                        <option value="">جميع طرق الدفع</option>
                        <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                        <option value="instapay" {{ request('payment_method') == 'instapay' ? 'selected' : '' }}>انستا باي</option>
                        <option value="vodafone_cash" {{ request('payment_method') == 'vodafone_cash' ? 'selected' : '' }}>فودافون كاش</option>
                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>نقدي</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn-primary w-full py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-search ml-2"></i>بحث
                    </button>
                </div>
            </form>
        </div>

        <!-- Payments Table -->
        <div class="glass-morphism-dark rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800 bg-opacity-50">
                        <tr>
                            <th class="text-right text-gray-400 p-3">المشترك</th>
                            <th class="text-right text-gray-400 p-3">المبلغ</th>
                            <th class="text-right text-gray-400 p-3">طريقة الدفع</th>
                            <th class="text-right text-gray-400 p-3">تفاصيل الدفع</th>
                            <th class="text-right text-gray-400 p-3">الحالة</th>
                            <th class="text-right text-gray-400 p-3">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                            <td class="p-3 text-white">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center ml-2">
                                        <i class="fas fa-user text-blue-400 text-xs"></i>
                                    </div>
                                    <div>
                                        <div class="text-white">{{ $payment->user->name ?? 'N/A' }}</div>
                                        <div class="text-gray-400 text-xs">{{ $payment->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 text-green-400 font-medium">{{ number_format($payment->amount, 2) }} ج.م</td>
                            <td class="p-3 text-white">
                                @switch($payment->payment_method)
                                    @case('bank_transfer') تحويل بنكي @break
                                    @case('instapay') انستا باي @break
                                    @case('vodafone_cash') فودافون كاش @break
                                    @case('cash') نقدي @break
                                    @default {{ $payment->payment_method }}
                                @endswitch
                            </td>
                            <td class="p-3">
                                @if(in_array($payment->payment_method, ['bank_transfer', 'instapay', 'vodafone_cash']))
                                    <div class="text-xs text-gray-300">
                                        <div>رقم المحول: <span class="text-white">{{ $payment->sender_phone ?? '—' }}</span></div>
                                        <div>صاحب الحساب: <span class="text-white">{{ $payment->account_holder_name ?? '—' }}</span></div>
                                    </div>
                                @elseif($payment->payment_method === 'cash')
                                    <div class="text-xs text-gray-300">
                                        <div>الموظف المستلم: <span class="text-white">{{ $payment->received_by_employee ?? '—' }}</span></div>
                                    </div>
                                @endif
                            </td>
                            <td class="p-3">
                                <span class="status-badge status-{{ $payment->status }}">
                                    @switch($payment->status)
                                        @case('approved') مقبولة @break
                                        @case('pending') معلقة @break
                                        @case('rejected') مرفوضة @break
                                        @default {{ $payment->status }}
                                    @endswitch
                                </span>
                            </td>
                            <td class="p-3 text-gray-400 text-sm">{{ $payment->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center">
                                <i class="fas fa-credit-card text-gray-400 text-5xl mb-4"></i>
                                <p class="text-gray-400 text-xl">لا توجد مدفوعات مسجلة</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($payments->hasPages())
        <div class="pagination">
            {{ $payments->links() }}
        </div>
        @endif
    </div>

    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>