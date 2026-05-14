<!-- Real-time Notification System -->
<div id="notificationSystem" class="fixed top-4 left-4 z-50 max-w-sm">
    <!-- Notification Container -->
    <div id="notificationContainer" class="space-y-2">
        <!-- Notifications will be dynamically added here -->
    </div>
</div>

<!-- Notification Bell (Header) -->
<div class="relative">
    <button id="notificationBell" class="relative p-2 text-gray-300 hover:text-white transition-colors">
        <i class="fas fa-bell text-xl"></i>
        <span id="notificationBadge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center hidden">0</span>
    </button>
    
    <!-- Notification Dropdown -->
    <div id="notificationDropdown" class="absolute right-0 mt-2 w-80 glass-morphism-dark rounded-lg shadow-lg hidden">
        <div class="p-4 border-b border-gray-700">
            <h3 class="text-white font-semibold">الإشعارات</h3>
        </div>
        <div id="notificationList" class="max-h-96 overflow-y-auto">
            <!-- Notifications will be loaded here -->
        </div>
        <div class="p-3 border-t border-gray-700">
            <button id="markAllRead" class="text-blue-400 hover:text-blue-300 text-sm">تحديد الكل كمقروء</button>
        </div>
    </div>
</div>

<script>
// Real-time Notification System
class NotificationSystem {
    constructor() {
        this.container = document.getElementById('notificationContainer');
        this.bell = document.getElementById('notificationBell');
        this.badge = document.getElementById('notificationBadge');
        this.dropdown = document.getElementById('notificationDropdown');
        this.list = document.getElementById('notificationList');
        this.markAllReadBtn = document.getElementById('markAllRead');
        
        this.unreadCount = 0;
        this.notifications = [];
        
        this.init();
    }
    
    init() {
        // Load initial notifications
        this.loadNotifications();
        
        // Setup event listeners
        this.bell.addEventListener('click', () => this.toggleDropdown());
        this.markAllReadBtn.addEventListener('click', () => this.markAllAsRead());
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.bell.contains(e.target) && !this.dropdown.contains(e.target)) {
                this.dropdown.classList.add('hidden');
            }
        });
        
        // Poll for new notifications every 30 seconds
        setInterval(() => this.checkNewNotifications(), 30000);
        
        // Play notification sound (optional)
        this.setupSound();
    }
    
    async loadNotifications() {
        try {
            const response = await fetch('/api/notifications');
            const data = await response.json();
            
            if (data.success) {
                this.notifications = data.notifications;
                this.renderNotifications();
                this.updateBadge();
            }
        } catch (error) {
            console.log('Could not load notifications');
        }
    }
    
    async checkNewNotifications() {
        try {
            const response = await fetch('/api/notifications/check');
            const data = await response.json();
            
            if (data.success && data.hasNew) {
                this.loadNotifications();
                this.showNewNotificationBanner();
            }
        } catch (error) {
            console.log('Could not check for new notifications');
        }
    }
    
    renderNotifications() {
        this.list.innerHTML = '';
        
        if (this.notifications.length === 0) {
            this.list.innerHTML = `
                <div class="p-4 text-center text-gray-400">
                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                    <p>لا توجد إشعارات</p>
                </div>
            `;
            return;
        }
        
        this.notifications.forEach(notification => {
            const item = this.createNotificationItem(notification);
            this.list.appendChild(item);
        });
    }
    
    createNotificationItem(notification) {
        const div = document.createElement('div');
        div.className = `p-3 border-b border-gray-700 hover:bg-gray-800 cursor-pointer transition-colors ${notification.is_read ? 'opacity-60' : ''}`;
        
        const icon = this.getNotificationIcon(notification.type);
        const color = this.getNotificationColor(notification.type);
        
        div.innerHTML = `
            <div class="flex items-start space-x-3 space-x-reverse">
                <div class="${color}">
                    <i class="fas ${icon}"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-white font-medium text-sm">${notification.title}</h4>
                    <p class="text-gray-300 text-xs mt-1">${notification.message}</p>
                    <p class="text-gray-500 text-xs mt-1">${this.formatTime(notification.created_at)}</p>
                </div>
                ${!notification.is_read ? '<div class="w-2 h-2 bg-blue-400 rounded-full"></div>' : ''}
            </div>
        `;
        
        if (notification.url) {
            div.addEventListener('click', () => {
                window.location.href = notification.url;
            });
        } else {
            div.addEventListener('click', () => {
                this.markAsRead(notification.id);
            });
        }
        
        return div;
    }
    
    showNotification(notification) {
        const notificationEl = document.createElement('div');
        notificationEl.className = 'glass-morphism-dark rounded-lg p-4 mb-2 transform transition-all duration-300 translate-x-0 opacity-100';
        
        const icon = this.getNotificationIcon(notification.type);
        const color = this.getNotificationColor(notification.type);
        
        notificationEl.innerHTML = `
            <div class="flex items-start space-x-3 space-x-reverse">
                <div class="${color}">
                    <i class="fas ${icon}"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-white font-medium">${notification.title}</h4>
                    <p class="text-gray-300 text-sm">${notification.message}</p>
                    <p class="text-gray-500 text-xs mt-1">${this.formatTime(notification.created_at)}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        this.container.appendChild(notificationEl);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notificationEl.style.opacity = '0';
            notificationEl.style.transform = 'translateX(100%)';
            setTimeout(() => notificationEl.remove(), 300);
        }, 5000);
        
        // Play sound
        this.playSound();
    }
    
    showNewNotificationBanner() {
        const banner = document.createElement('div');
        banner.className = 'fixed top-20 left-1/2 transform -translate-x-1/2 glass-morphism-dark rounded-lg px-4 py-2 text-white z-50';
        banner.innerHTML = '<i class="fas fa-bell ml-2"></i> لديك إشعارات جديدة';
        
        document.body.appendChild(banner);
        
        setTimeout(() => {
            banner.style.opacity = '0';
            setTimeout(() => banner.remove(), 300);
        }, 3000);
    }
    
    toggleDropdown() {
        this.dropdown.classList.toggle('hidden');
        if (!this.dropdown.classList.contains('hidden')) {
            this.loadNotifications();
        }
    }
    
    async markAsRead(notificationId) {
        try {
            await fetch(`/api/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            });
            
            this.loadNotifications();
        } catch (error) {
            console.log('Could not mark notification as read');
        }
    }
    
    async markAllAsRead() {
        try {
            await fetch('/api/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            });
            
            this.loadNotifications();
        } catch (error) {
            console.log('Could not mark all notifications as read');
        }
    }
    
    updateBadge() {
        this.unreadCount = this.notifications.filter(n => !n.is_read).length;
        
        if (this.unreadCount > 0) {
            this.badge.textContent = this.unreadCount;
            this.badge.classList.remove('hidden');
        } else {
            this.badge.classList.add('hidden');
        }
    }
    
    getNotificationIcon(type) {
        const icons = {
            'staff_created' => 'fa-user-plus',
            'staff_updated' => 'fa-user-edit',
            'staff_deleted' => 'fa-user-minus',
            'trainer_created' => 'fa-dumbbell',
            'attendance_late' => 'fa-clock',
            'attendance_absent' => 'fa-exclamation-triangle',
            'attendance_check_in' => 'fa-sign-in-alt',
            'attendance_check_out' => 'fa-sign-out-alt',
            'attendance_activity' => 'fa-fingerprint',
            'new_user' => 'fa-user-plus',
            'account_approved' => 'fa-check-circle',
            'account_rejected' => 'fa-times-circle',
            'new_payment' => 'fa-dollar-sign',
            'payment_approved' => 'fa-check',
            'new_subscription' => 'fa-crown',
            'system_maintenance' => 'fa-tools',
        };
        return icons[type] || 'fa-bell';
    }
    
    getNotificationColor(type) {
        const colors = {
            'staff_created' => 'text-green-400',
            'staff_updated' => 'text-blue-400',
            'staff_deleted' => 'text-red-400',
            'trainer_created' => 'text-purple-400',
            'attendance_late' => 'text-yellow-400',
            'attendance_absent' => 'text-red-400',
            'attendance_check_in' => 'text-green-400',
            'attendance_check_out' => 'text-blue-400',
            'attendance_activity' => 'text-cyan-400',
            'new_user' => 'text-blue-400',
            'account_approved' => 'text-green-400',
            'account_rejected' => 'text-red-400',
            'new_payment' => 'text-yellow-400',
            'payment_approved' => 'text-green-400',
            'new_subscription' => 'text-purple-400',
            'system_maintenance' => 'text-orange-400',
        };
        return colors[type] || 'text-gray-400';
    }
    
    formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;
        
        const minutes = Math.floor(diff / 60000);
        const hours = Math.floor(diff / 3600000);
        const days = Math.floor(diff / 86400000);
        
        if (minutes < 1) return 'الآن';
        if (minutes < 60) return `منذ ${minutes} دقيقة`;
        if (hours < 24) return `منذ ${hours} ساعة`;
        if (days < 7) return `منذ ${days} يوم`;
        return date.toLocaleDateString('ar-SA');
    }
    
    setupSound() {
        // Create audio element for notification sound
        this.audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBTGH0fPTgjMGHm7A7+OZURE');
        this.audio.volume = 0.3;
    }
    
    playSound() {
        try {
            this.audio.play();
        } catch (e) {
            // Ignore errors if sound can't play
        }
    }
}

// Initialize notification system when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.notificationSystem = new NotificationSystem();
    
    // Listen for real-time events (if using WebSocket)
    if (window.Echo) {
        window.Echo.private(`user.${window.userId}`)
            .listen('.NotificationCreated', (e) => {
                window.notificationSystem.showNotification(e.notification);
                window.notificationSystem.loadNotifications();
            });
    }
});

// Global function to show notifications from anywhere
function showNotification(title, message, type = 'info', url = null) {
    const notification = {
        title,
        message,
        type,
        url,
        created_at: new Date().toISOString(),
        is_read: false
    };
    
    if (window.notificationSystem) {
        window.notificationSystem.showNotification(notification);
    }
}
</script>
