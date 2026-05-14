<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إدارة الأعضاء - Zeus Gym</title>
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
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transition: all 0.3s ease;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .status-active {
            background: rgba(34, 197, 94, 0.1);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .status-pending {
            background: rgba(251, 191, 36, 0.1);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }
        
        .status-suspended {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        .search-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
        }
        
        .filter-select {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }
        
        .filter-select:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #3b82f6;
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
        }
        
        .filter-select option {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            border: none;
        }
        
        .user-row {
            transition: all 0.3s ease;
        }
        
        .user-row:hover {
            background: rgba(59, 130, 246, 0.05);
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }
        
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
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

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold gradient-text mb-2">إدارة الأعضاء</h2>
            <p class="text-gray-400">عرض وإدارة جميع حسابات الأعضاء في النظام</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-blue-400 mb-2">{{ $totalUsers }}</div>
                <p class="text-gray-400">إجمالي الأعضاء</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-green-400 mb-2">{{ $activeUsers }}</div>
                <p class="text-gray-400">نشط</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-yellow-400 mb-2">{{ $pendingUsers }}</div>
                <p class="text-gray-400">في انتظار</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-red-400 mb-2">{{ $suspendedUsers }}</div>
                <p class="text-gray-400">معلق</p>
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
                            id="searchInput"
                            placeholder="البحث بالاسم أو البريد الإلكتروني أو الهاتف..."
                            class="search-input w-full px-4 py-3 pr-10 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                        >
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Status Filter -->
                <div>
                    <select id="statusFilter" class="filter-select w-full px-4 py-3 rounded-lg text-white focus:outline-none">
                        <option value="">جميع الحالات</option>
                        <option value="active">نشط</option>
                        <option value="pending">في انتظار</option>
                        <option value="suspended">معلق</option>
                    </select>
                </div>
                
                <!-- Plan Filter -->
                <div>
                    <select id="planFilter" class="filter-select w-full px-4 py-3 rounded-lg text-white focus:outline-none">
                        <option value="">جميع الخطط</option>
                        <option value="basic">خطة أساسية</option>
                        <option value="advanced">خطة متقدمة</option>
                        <option value="vip">خطة VIP</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="glass-morphism-dark rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <div class="table-responsive"><table class="w-full">
                    <thead class="bg-gray-800 bg-opacity-50">
                        <tr>
                            <th class="text-right text-gray-400 p-3">المستخدم</th>
                            <th class="text-right text-gray-400 p-3">البريد الإلكتروني</th>
                            <th class="text-right text-gray-400 p-3">الهاتف</th>
                            <th class="text-right text-gray-400 p-3">الخطة</th>
                            <th class="text-right text-gray-400 p-3">الحالة</th>
                            <th class="text-right text-gray-400 p-3">تاريخ التسجيل</th>
                            <th class="text-right text-gray-400 p-3">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        @foreach($users as $user)
                        <tr class="user-row border-b border-gray-700" data-name="{{ $user->userable->name ?? '' }}" data-email="{{ $user->email }}" data-phone="{{ $user->userable->phone ?? '' }}" data-status="{{ $user->account_status ?? '' }}" data-plan="{{ $user->userable->subscription_plan_id ?? 1 }}">
                            <td class="p-3">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center ml-3">
                                        <i class="fas fa-user text-blue-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">{{ $user->userable->name ?? $user->email }}</p>
                                        <p class="text-gray-400 text-sm">{{ $user->userable->card_id ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 text-white">{{ $user->email }}</td>
                            <td class="p-3 text-white">{{ $user->userable->phone ?? '' }}</td>
                            <td class="p-3 text-white">
                                @switch($user->userable->subscription_plan_id ?? 1)
                                    @case(1)
                                        خطة أساسية
                                        @break
                                    @case(2)
                                        خطة متقدمة
                                        @break
                                    @case(3)
                                        خطة VIP
                                        @break
                                    @default
                                        غير محدد
                                @endswitch
                            </td>
                            <td class="p-3">
                                @if($user->userable && $user->userable->account_status == 'active')
                                    <span class="status-badge status-active">نشط</span>
                                @elseif($user->userable && $user->userable->account_status == 'pending')
                                    <span class="status-badge status-pending">في انتظار</span>
                                @else
                                    <span class="status-badge status-suspended">معلق</span>
                                @endif
                            </td>
                            <td class="p-3 text-gray-400">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td class="p-3">
                                <div class="flex space-x-2 space-x-reverse">
                                    <button onclick="loginAsUser({{ $user->id }})" class="text-green-400 hover:text-green-300" title="تسجيل الدخول">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </button>
                                    <button onclick="changePassword({{ $user->id }}, '{{ $user->name }}')" class="text-blue-400 hover:text-blue-300" title="تغيير كلمة المرور">
                                        <i class="fas fa-key"></i>
                                    </button>
                                    <button onclick="changeSubscription({{ $user->id }}, '{{ $user->name }}', {{ $user->subscription_plan_id ?? 1 }})" class="text-yellow-400 hover:text-yellow-300" title="تغيير الخطة">
                                        <i class="fas fa-crown"></i>
                                    </button>
                                    <button onclick="toggleUserStatus({{ $user->id }}, '{{ $user->account_status }}')" class="text-purple-400 hover:text-purple-300" title="تغيير الحالة">
                                        <i class="fas fa-toggle-on"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table></div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-between items-center">
            <div class="text-gray-400 text-sm">
                عرض {{ $users->firstItem() }} إلى {{ $users->lastItem() }} من {{ $users->total() }} عضو
            </div>
            <div class="flex space-x-2 space-x-reverse">
                @if($users->hasPages())
                    {{ $users->links() }}
                @endif
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div id="changePasswordModal" class="modal">
        <div class="modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">تغيير كلمة المرور</h3>
                <button onclick="closeModal('changePasswordModal')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="changePasswordForm" class="space-y-4">
                <input type="hidden" id="passwordUserId" name="user_id">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">اسم المستخدم</label>
                    <input type="text" id="passwordUserName" readonly class="search-input w-full px-4 py-3 rounded-lg text-white bg-opacity-20">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">كلمة المرور الجديدة</label>
                    <input type="password" name="password" required class="search-input w-full px-4 py-3 rounded-lg text-white">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" required class="search-input w-full px-4 py-3 rounded-lg text-white">
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <button type="submit" class="btn-primary flex-1 py-3 rounded-lg text-white font-medium">
                        حفظ التغييرات
                    </button>
                    <button type="button" onclick="closeModal('changePasswordModal')" class="glass-morphism-dark flex-1 py-3 rounded-lg text-white font-medium">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Subscription Modal -->
    <div id="changeSubscriptionModal" class="modal">
        <div class="modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">تغيير خطة الاشتراك</h3>
                <button onclick="closeModal('changeSubscriptionModal')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="changeSubscriptionForm" class="space-y-4">
                <input type="hidden" id="subscriptionUserId" name="user_id">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">اسم المستخدم</label>
                    <input type="text" id="subscriptionUserName" readonly class="search-input w-full px-4 py-3 rounded-lg text-white bg-opacity-20">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">خطة الاشتراك</label>
                    <select name="subscription_plan_id" class="filter-select w-full px-4 py-3 rounded-lg text-white">
                        <option value="1">خطة أساسية (500 ج.م)</option>
                        <option value="2">خطة متقدمة (800 ج.م)</option>
                        <option value="3">خطة VIP (1500 ج.م)</option>
                    </select>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <button type="submit" class="btn-primary flex-1 py-3 rounded-lg text-white font-medium">
                        حفظ التغييرات
                    </button>
                    <button type="button" onclick="closeModal('changeSubscriptionModal')" class="glass-morphism-dark flex-1 py-3 rounded-lg text-white font-medium">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTableBody tr');
            
            rows.forEach(row => {
                const name = (row.dataset.name || '').toLowerCase();
                const email = (row.dataset.email || '').toLowerCase();
                const phone = (row.dataset.phone || '').toLowerCase();
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Status filter
        document.getElementById('statusFilter').addEventListener('change', function(e) {
            const status = e.target.value;
            const rows = document.querySelectorAll('#usersTableBody tr');
            
            console.log('=== Status Filter Debug ===');
            console.log('Selected status:', status);
            console.log('Total rows found:', rows.length);
            
            let visibleCount = 0;
            let hiddenCount = 0;
            
            rows.forEach((row, index) => {
                const rowStatus = row.dataset.status || '';
                const shouldShow = status === '' || rowStatus === status;
                
                console.log(`Row ${index}: data-status="${rowStatus}" -> should show: ${shouldShow}`);
                
                if (shouldShow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                    hiddenCount++;
                }
            });
            
            console.log(`Visible: ${visibleCount}, Hidden: ${hiddenCount}`);
            console.log('=== End Debug ===');
        });

        // Plan filter
        document.getElementById('planFilter').addEventListener('change', function(e) {
            const plan = e.target.value;
            const rows = document.querySelectorAll('#usersTableBody tr');
            
            rows.forEach(row => {
                const planId = row.dataset.plan;
                let planName = '';
                
                switch(planId) {
                    case '1':
                        planName = 'basic';
                        break;
                    case '2':
                        planName = 'advanced';
                        break;
                    case '3':
                        planName = 'vip';
                        break;
                    default:
                        planName = '';
                }
                
                if (plan === '' || planName === plan) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Login as user
        function loginAsUser(userId) {
            if (confirm('هل أنت متأكد من تسجيل الدخول بهذا المستخدم؟')) {
                fetch(`/admin/login-as-user/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = data.redirect;
                    } else {
                        alert('حدث خطأ: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ في الاتصال');
                });
            }
        }

        // Change password
        function changePassword(userId, userName) {
            document.getElementById('passwordUserId').value = userId;
            document.getElementById('passwordUserName').value = userName;
            document.getElementById('changePasswordModal').classList.add('show');
        }

        // Change subscription
        function changeSubscription(userId, userName, currentPlan) {
            document.getElementById('subscriptionUserId').value = userId;
            document.getElementById('subscriptionUserName').value = userName;
            document.getElementById('changeSubscriptionModal').classList.add('show');
            
            // Set current plan as selected
            document.querySelector('select[name="subscription_plan_id"]').value = currentPlan;
        }

        // Toggle user status
        function toggleUserStatus(userId, currentStatus) {
            const newStatus = currentStatus === 'active' ? 'suspended' : 'active';
            const action = newStatus === 'active' ? 'تفعيل' : 'تعليق';
            
            if (confirm(`هل أنت متأكد من ${action} هذا المستخدم؟`)) {
                fetch(`/admin/toggle-user-status/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('حدث خطأ: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('حدث خطأ في الاتصال');
                });
            }
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        // Handle change password form submission
        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const userId = formData.get('user_id');
            
            fetch(`/admin/change-user-password/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم تغيير كلمة المرور بنجاح');
                    closeModal('changePasswordModal');
                    this.reset();
                } else {
                    alert('حدث خطأ: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        });

        // Handle change subscription form submission
        document.getElementById('changeSubscriptionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const userId = formData.get('user_id');
            
            fetch(`/admin/change-user-subscription/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم تغيير خطة الاشتراك بنجاح');
                    closeModal('changeSubscriptionModal');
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
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

