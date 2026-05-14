<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>الدعم الفني - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        body { font-family: 'Tajawal', sans-serif; background: linear-gradient(135deg, #0f0f23, #1a1a3e, #0f0f23); min-height: 100vh; }
        .glass { background: rgba(0,0,0,0.3); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="text-white p-6">
    <div class="container mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold" style="background: linear-gradient(135deg,#3b82f6,#1e40af); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="fas fa-headset ml-2"></i>الدعم الفني
            </h1>
            <a href="{{ url('/admin/control-panel') }}" class="text-gray-300 hover:text-blue-400"><i class="fas fa-arrow-left ml-2"></i>العودة</a>
        </div>

        <div class="glass rounded-xl overflow-hidden">
            <div class="table-responsive"><table class="w-full">
                <thead class="bg-gray-800 bg-opacity-50">
                    <tr>
                        <th class="text-right p-3 text-gray-400">المستخدم</th>
                        <th class="text-right p-3 text-gray-400">الموضوع</th>
                        <th class="text-right p-3 text-gray-400">آخر رسالة</th>
                        <th class="text-right p-3 text-gray-400">الحالة</th>
                        <th class="text-right p-3 text-gray-400">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($conversations as $conv)
                    <tr class="border-t border-gray-700 hover:bg-gray-800 hover:bg-opacity-30">
                        <td class="p-3">{{ $conv->user->name ?? 'N/A' }}</td>
                        <td class="p-3">{{ $conv->subject }}</td>
                        <td class="p-3 text-sm text-gray-400">{{ $conv->messages->first()->message ?? '—' }}</td>
                        <td class="p-3">
                            @if($conv->status == 'waiting_admin')
                                <span class="px-2 py-1 rounded-full text-xs bg-red-500 bg-opacity-20 text-red-400">بانتظار الرد</span>
                            @elseif($conv->status == 'open')
                                <span class="px-2 py-1 rounded-full text-xs bg-green-500 bg-opacity-20 text-green-400">مفتوحة</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs bg-gray-500 bg-opacity-20 text-gray-400">مغلقة</span>
                            @endif
                        </td>
                        <td class="p-3">
                            <a href="{{ route('admin.support-chats.show', $conv->id) }}" class="text-blue-400 hover:text-blue-300">
                                <i class="fas fa-reply ml-1"></i>رد
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center p-8 text-gray-400">لا توجد محادثات</td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </div>
        <div class="mt-4">{{ $conversations->links() }}</div>
    </div>
    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

