<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $conversation->user->name ?? 'محادثة' }} - Zeus Gym</title>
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
    <div class="container mx-auto max-w-3xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('admin.support-chats.index') }}" class="text-gray-400 hover:text-blue-400 text-sm"><i class="fas fa-arrow-right ml-1"></i>العودة</a>
                <h2 class="text-2xl font-bold mt-2" style="background: linear-gradient(135deg,#3b82f6,#1e40af); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    {{ $conversation->user->name ?? 'مستخدم' }}
                </h2>
                <p class="text-gray-400 text-sm">{{ $conversation->user->email ?? '' }}</p>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 rounded-full text-sm {{ $conversation->status == 'waiting_admin' ? 'bg-red-500 bg-opacity-20 text-red-400' : ($conversation->status == 'open' ? 'bg-green-500 bg-opacity-20 text-green-400' : 'bg-gray-500 bg-opacity-20 text-gray-400') }}">
                    {{ $conversation->status == 'waiting_admin' ? 'بانتظار الرد' : ($conversation->status == 'open' ? 'مفتوحة' : 'مغلقة') }}
                </span>
                @if($conversation->status != 'closed')
                <button onclick="closeChat({{ $conversation->id }})" class="text-sm text-gray-400 hover:text-red-400"><i class="fas fa-times ml-1"></i>إغلاق</button>
                @endif
            </div>
        </div>

        <!-- Messages -->
        <div id="chatMessages" class="glass rounded-xl p-4 space-y-3 mb-4" style="height: 400px; overflow-y: auto;">
            @foreach($conversation->messages as $msg)
                <div class="flex {{ $msg->sender == 'admin' ? 'justify-start' : ($msg->sender == 'user' ? 'justify-end' : 'justify-start') }}">
                    <div class="rounded-lg p-3 max-w-[75%] text-sm {{ $msg->sender == 'admin' ? 'bg-green-700 bg-opacity-50' : ($msg->sender == 'user' ? 'bg-blue-600' : 'bg-gray-700 bg-opacity-50') }}">
                        @if($msg->sender == 'admin')
                            <p class="text-xs text-green-300 mb-1"><i class="fas fa-shield-alt ml-1"></i>الإدارة</p>
                        @elseif($msg->sender == 'ai')
                            <p class="text-xs text-gray-400 mb-1"><i class="fas fa-robot ml-1"></i>المساعد الذكي</p>
                        @else
                            <p class="text-xs text-blue-300 mb-1"><i class="fas fa-user ml-1"></i>{{ $conversation->user->name ?? 'مستخدم' }}</p>
                        @endif
                        <p class="text-gray-100">{{ $msg->message }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Reply Form -->
        @if($conversation->status != 'closed')
        <form id="replyForm" class="flex gap-2">
            <input type="text" id="replyInput" placeholder="اكتب ردك..." class="flex-1 bg-gray-800 text-white rounded-lg px-4 py-3 text-sm border border-gray-600 focus:border-blue-500 focus:outline-none" required>
            <button type="submit" class="bg-green-600 hover:bg-green-500 text-white rounded-lg px-6 py-3"><i class="fas fa-paper-plane ml-2"></i>إرسال</button>
        </form>
        @endif
    </div>

    <script>
        document.getElementById('replyForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const input = document.getElementById('replyInput');
            const msg = input.value.trim();
            if (!msg) return;

            fetch('{{ route("admin.support-chats.reply", $conversation->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: msg })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) location.reload();
            });
        });

        function closeChat(id) {
            if (!confirm('إغلاق المحادثة؟')) return;
            fetch(`/admin/support-chats/${id}/close`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            }).then(() => location.reload());
        }

        // Auto scroll to bottom
        const msgs = document.getElementById('chatMessages');
        msgs.scrollTop = msgs.scrollHeight;
    </script>
    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

