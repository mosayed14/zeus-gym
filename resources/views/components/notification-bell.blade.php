@auth
@if(auth()->user()->isAdmin())
<div class="relative">
    <!-- Notification Bell -->
    <button onclick="toggleNotifications()" class="relative p-2 text-gray-300 hover:text-white transition-colors">
        <i class="fas fa-bell text-xl"></i>
        @php
            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->count();
        @endphp
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Notifications Dropdown -->
    <div id="notifications-dropdown" class="hidden absolute right-0 mt-2 w-80 glass-morphism-dark rounded-lg shadow-xl border border-gray-700 z-50">
        <div class="p-4 border-b border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-white font-semibold">الإشعارات</h3>
                <button onclick="markAllAsRead()" class="text-blue-400 hover:text-blue-300 text-sm">
                    تعريف الكل كمقروء
                </button>
            </div>
        </div>
        
        <div class="max-h-96 overflow-y-auto">
            @php
                    $notifications = \App\Models\Notification::where('user_id', auth()->id())
                        ->orderBy('created_at', 'desc')
                        ->take(10)
                        ->get();
                @endphp
                
                @forelse($notifications as $notification)
                        <div class="p-4 border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30 transition-colors cursor-pointer" 
                             onclick="markAsRead({{ $notification->id }}, '{{ $notification->url ?? '#' }}')">
                            <div class="flex items-start space-x-3 space-x-reverse">
                                <div class="flex-shrink-0">
                                    <i class="fas {{ $notification->getIcon() }} {{ $notification->getColor() }} text-lg"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start">
                                        <h4 class="text-white font-medium text-sm">{{ $notification->title }}</h4>
                                        @if(!$notification->is_read)
                                            <span class="inline-block w-2 h-2 bg-blue-500 rounded-full"></span>
                                        @endif
                                    </div>
                                    <p class="text-gray-300 text-sm mt-1">{{ $notification->message }}</p>
                                    <p class="text-gray-500 text-xs mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        <i class="fas fa-bell-slash text-3xl mb-2"></i>
                        <p>لا توجد إشعارات جديدة</p>
                    </div>
                @endforelse
        </div>
        
        @php
            $totalNotifications = \App\Models\Notification::where('user_id', auth()->id())->count();
        @endphp
        @if($totalNotifications > 10)
            <div class="p-4 text-center border-t border-gray-700">
                <a href="#" class="text-blue-400 hover:text-blue-300 text-sm">
                    عرض جميع الإشعارات
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function toggleNotifications() {
    const dropdown = document.getElementById('notifications-dropdown');
    dropdown.classList.toggle('hidden');
    
    // Close dropdown when clicking outside
    if (!dropdown.classList.contains('hidden')) {
        setTimeout(() => {
            document.addEventListener('click', closeNotificationsOutside);
        }, 100);
    }
}

function closeNotificationsOutside(event) {
    const dropdown = document.getElementById('notifications-dropdown');
    if (!dropdown.contains(event.target)) {
        dropdown.classList.add('hidden');
        document.removeEventListener('click', closeNotificationsOutside);
    }
}

function markAsRead(notificationId, url) {
    if (url && url !== '#') {
        window.location.href = url;
        return;
    }
    
    fetch(`/api/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI
            location.reload();
        }
    });
}

function markAllAsRead() {
    fetch('/api/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endif
@endauth
