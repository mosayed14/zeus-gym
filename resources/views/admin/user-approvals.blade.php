<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>موافقات المستخدمين - Zeus Gym</title>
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
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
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
        
        .user-card {
            transition: all 0.3s ease;
        }
        
        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .status-pending {
            background: rgba(251, 191, 36, 0.1);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }
        
        .status-active {
            background: rgba(34, 197, 94, 0.1);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .status-suspended {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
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
            <h2 class="text-3xl font-bold gradient-text mb-2">موافقات المستخدمين</h2>
            <p class="text-gray-400">مراجعة والموافقة على طلبات إنشاء الحسابات الجديدة</p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-yellow-400 mb-2">{{ $pendingUsers->count() }}</div>
                <p class="text-gray-400">في انتظار الموافقة</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-green-400 mb-2">{{ $approvedUsers->count() ?? 0 }}</div>
                <p class="text-gray-400">موافق عليه اليوم</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-red-400 mb-2">{{ $rejectedUsers->count() ?? 0 }}</div>
                <p class="text-gray-400">مرفوض اليوم</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-blue-400 mb-2">{{ $totalUsers->count() ?? 0 }}</div>
                <p class="text-gray-400">إجمالي المستخدمين</p>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="glass-morphism-dark rounded-xl p-4 mb-6">
            <div class="flex space-x-4 space-x-reverse">
                <button onclick="filterUsers('pending', this)" class="filter-btn px-4 py-2 rounded-lg text-yellow-400 bg-yellow-400 bg-opacity-20 border border-yellow-400 border-opacity-30">
                    في انتظار الموافقة
                </button>
                <button onclick="filterUsers('all', this)" class="filter-btn px-4 py-2 rounded-lg text-gray-300 hover:bg-gray-700">
                    جميع المستخدمين
                </button>
                <button onclick="filterUsers('active', this)" class="filter-btn px-4 py-2 rounded-lg text-gray-300 hover:bg-gray-700">
                    نشط
                </button>
                <button onclick="filterUsers('suspended', this)" class="filter-btn px-4 py-2 rounded-lg text-gray-300 hover:bg-gray-700">
                    معلق
                </button>
            </div>
        </div>

        <!-- Pending Users -->
        <div id="pending-users" class="user-approvals">
            <h3 class="text-xl font-semibold text-white mb-4">المستخدمون في انتظار الموافقة</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @forelse($pendingUsers ?? collect() as $user)
                <div class="user-card glass-morphism-dark rounded-xl p-6 user-row" data-user-id="{{ $user->id }}">
                    <!-- User Info -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center ml-3">
                                <i class="fas fa-user text-blue-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-medium">{{ $user->name ?? '' }}</h4>
                                <p class="text-gray-400 text-sm">{{ $user->email ?? '' }}</p>
                                <p class="text-gray-400 text-sm">{{ $user->phone ?? '' }}</p>
                            </div>
                        </div>
                        <span class="status-badge status-pending">في انتظار</span>
                    </div>

                    <!-- User Details -->
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">الرقم التعريفي:</span>
                            <span class="text-white">{{ $user->card_id ?? '' }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">تاريخ التسجيل:</span>
                            <span class="text-white">{{ $user->created_at?->format('Y-m-d H:i') }}</span>
                        </div>
                        @if($user->birth_date)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">تاريخ الميلاد:</span>
                            <span class="text-white">{{ is_string($user->birth_date) ? $user->birth_date : $user->birth_date->format('Y-m-d') }}</span>
                        </div>
                        @endif
                        @if($user->gender)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">الجنس:</span>
                            <span class="text-white">{{ $user->gender == 'male' ? 'ذكر' : ($user->gender == 'female' ? 'أنثى' : 'أخرى') }}</span>
                        </div>
                        @endif
                        @if($user->address)
                        <div class="text-sm">
                            <span class="text-gray-400">العنوان:</span>
                            <p class="text-white mt-1">{{ $user->address }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <button type="button" 
                                class="btn-success w-full py-2 px-4 rounded-lg text-white font-medium"
                                onclick="approveUser({{ $user->id }})">
                            <i class="fas fa-check ml-2"></i>قبول
                        </button>
                        <button type="button" 
                                class="btn-danger w-full py-2 px-4 rounded-lg text-white font-medium"
                                onclick="rejectUser({{ $user->id }})">
                            <i class="fas fa-times ml-2"></i>رفض
                        </button>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-user-check text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-400 text-xl">لا توجد طلبات في انتظار الموافقة</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- All Users (Hidden by default) -->
        <div id="all-users" class="user-approvals hidden">
            <h3 class="text-xl font-semibold text-white mb-4">جميع المستخدمين</h3>
            <div class="overflow-x-auto">
                <div class="table-responsive"><table class="w-full glass-morphism-dark rounded-xl overflow-hidden">
                    <thead class="bg-gray-800 bg-opacity-50">
                        <tr>
                            <th class="text-right text-gray-400 p-3">الاسم</th>
                            <th class="text-right text-gray-400 p-3">البريد الإلكتروني</th>
                            <th class="text-right text-gray-400 p-3">الهاتف</th>
                            <th class="text-right text-gray-400 p-3">الحالة</th>
                            <th class="text-right text-gray-400 p-3">تاريخ التسجيل</th>
                            <th class="text-right text-gray-400 p-3">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allUsers ?? collect() as $user)
                        <tr class="border-b border-gray-700 hover:bg-gray-800 hover:bg-opacity-30" data-status="{{ $user->account_status }}">
                            <td class="p-3 text-white">{{ $user->name ?? '' }}</td>
                            <td class="p-3 text-white">{{ $user->email ?? '' }}</td>
                            <td class="p-3 text-white">{{ $user->phone ?? '' }}</td>
                            <td class="p-3">
                                @if($user->account_status == 'pending')
                                    <span class="status-badge status-pending">في انتظار</span>
                                @elseif($user->account_status == 'active')
                                    <span class="status-badge status-active">نشط</span>
                                @else
                                    <span class="status-badge status-suspended">معلق</span>
                                @endif
                            </td>
                            <td class="p-3 text-white">{{ $user->created_at?->format('Y-m-d') }}</td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    @if($user->account_status == 'pending')
                                        <button onclick="approveUser({{ $user->id }})" class="text-green-400 hover:text-green-300 bg-transparent border-0 cursor-pointer">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button onclick="rejectUser({{ $user->id }})" class="text-red-400 hover:text-red-300 bg-transparent border-0 cursor-pointer">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                    <a href="#" class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>

    <script>
        function filterUsers(filter, btn) {
            if (!btn) btn = event?.target;
            
            // Remove active class from all buttons
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('text-yellow-400', 'bg-yellow-400', 'bg-opacity-20', 'border', 'border-yellow-400', 'border-opacity-30');
                b.classList.add('text-gray-300', 'hover:bg-gray-700');
            });
            
            if (filter === 'pending') {
                // Show pending section, hide all-users
                document.getElementById('pending-users').classList.remove('hidden');
                document.getElementById('all-users').classList.add('hidden');
            } else {
                // Show all-users section, hide pending
                document.getElementById('pending-users').classList.add('hidden');
                document.getElementById('all-users').classList.remove('hidden');
                
                // Filter rows by status
                document.querySelectorAll('#all-users tbody tr').forEach(row => {
                    const status = row.getAttribute('data-status');
                    if (filter === 'all' || status === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            if (btn) {
                btn.classList.remove('text-gray-300', 'hover:bg-gray-700');
                btn.classList.add('text-yellow-400', 'bg-yellow-400', 'bg-opacity-20', 'border', 'border-yellow-400', 'border-opacity-30');
            }
        }

        function approveUser(userId) {
            if (!confirm('هل أنت متأكد من قبول هذا المستخدم؟')) {
                return;
            }

            fetch(`/admin/users/approve/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.requires_subscription) {
                        // Show subscription selection modal
                        showSubscriptionModal(userId, data.user_id, data.user_name, data.user_email);
                    } else {
                        // Show success message
                        showNotification('تم قبول المستخدم بنجاح', 'success');
                        
                        // Remove the user card from the list
                        const userCard = document.querySelector(`[data-user-id="${userId}"]`);
                        if (userCard) {
                            userCard.remove();
                        }
                        
                        // Update statistics
                        updateStatistics();
                        
                        // Check if no more pending users
                        const pendingContainer = document.getElementById('pending-users');
                        const remainingUsers = pendingContainer.querySelectorAll('.user-row');
                        if (remainingUsers.length === 0) {
                            pendingContainer.innerHTML = `
                                <div class="col-span-full text-center py-12">
                                    <i class="fas fa-user-check text-gray-400 text-5xl mb-4"></i>
                                    <p class="text-gray-400 text-xl">لا توجد طلبات في انتظار الموافقة</p>
                                </div>
                            `;
                        }
                    }
                } else {
                    showNotification('حدث خطأ، يرجى المحاولة مرة أخرى', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('حدث خطأ في الاتصال', 'error');
            });
        }

        function rejectUser(userId) {
            if (!confirm('هل أنت متأكد من رفض هذا المستخدم؟')) {
                return;
            }

            fetch(`/admin/users/reject/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showNotification('تم رفض المستخدم بنجاح', 'success');
                    
                    // Remove the user card from the list
                    const userCard = document.querySelector(`[data-user-id="${userId}"]`);
                    if (userCard) {
                        userCard.remove();
                    }
                    
                    // Update statistics
                    updateStatistics();
                    
                    // Check if no more pending users
                    const pendingContainer = document.getElementById('pending-users');
                    const remainingUsers = pendingContainer.querySelectorAll('.user-row');
                    if (remainingUsers.length === 0) {
                        pendingContainer.innerHTML = `
                            <div class="col-span-full text-center py-12">
                                <i class="fas fa-user-check text-gray-400 text-5xl mb-4"></i>
                                <p class="text-gray-400 text-xl">لا توجد طلبات في انتظار الموافقة</p>
                            </div>
                        `;
                    }
                } else {
                    showNotification('حدث خطأ، يرجى المحاولة مرة أخرى', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('حدث خطأ في الاتصال', 'error');
            });
        }

        function showNotification(message, type) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg text-white z-50 ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} ml-2"></i>
                    ${message}
                </div>
            `;
            
            // Add to page
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        function updateStatistics() {
            // Update pending count
            const pendingCount = document.querySelectorAll('#pending-users .user-row').length;
            const pendingCountElement = document.querySelector('.text-yellow-400.text-3xl');
            if (pendingCountElement) {
                pendingCountElement.textContent = pendingCount;
            }
        }

        function showSubscriptionModal(subscriberId, userId, userName, userEmail) {
            // Create modal HTML
            const modalHtml = `
                <div id="subscriptionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="glass-morphism-dark rounded-xl p-6 max-w-md w-full mx-4">
                        <h3 class="text-xl font-semibold text-white mb-4">إنشاء اشتراك للمستخدم</h3>
                        <div class="mb-4">
                            <p class="text-gray-300">المستخدم: <span class="text-white font-medium">${userName}</span></p>
                            <p class="text-gray-300">البريد: <span class="text-white">${userEmail}</span></p>
                        </div>
                        
                        <form id="subscriptionForm" class="space-y-4">
                            <input type="hidden" name="subscriber_id" value="${subscriberId}">
                            <input type="hidden" name="user_id" value="${userId}">
                            
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">اختر باقة الاشتراك</label>
                                <select name="plan_id" class="select-glass w-full px-4 py-3 rounded-lg text-white" required>
                                    <option value="">اختر الباقة</option>
                                </select>
                            </div>
                            
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">طريقة الدفع</label>
                        <select name="payment_method" id="payment_method" class="select-glass w-full px-4 py-3 rounded-lg text-white" required onchange="togglePaymentFields()">
                            <option value="">اختر طريقة الدفع</option>
                            <option value="bank_transfer">تحويل بنكي</option>
                            <option value="instapay">انستا باي</option>
                            <option value="vodafone_cash">فودافون كاش</option>
                            <option value="cash">نقدي</option>
                        </select>
                    </div>

                    <!-- Transfer details (bank_transfer, instapay, vodafone_cash) -->
                    <div id="transfer_fields" class="space-y-4 hidden">
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">رقم الهاتف المحول منه</label>
                            <input type="text" name="sender_phone" class="select-glass w-full px-4 py-3 rounded-lg text-white" placeholder="أدخل رقم الهاتف المحول منه">
                        </div>
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">اسم صاحب الحساب</label>
                            <input type="text" name="account_holder_name" class="select-glass w-full px-4 py-3 rounded-lg text-white" placeholder="أدخل اسم صاحب الحساب">
                        </div>
                    </div>

                    <!-- Cash fields -->
                    <div id="cash_fields" class="space-y-4 hidden">
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">اسم الموظف المستلم</label>
                            <input type="text" name="received_by_employee" class="select-glass w-full px-4 py-3 rounded-lg text-white" placeholder="أدخل اسم الموظف الذي استلم الدفع">
                        </div>
                    </div>
                            
                            <div class="flex space-x-3 space-x-reverse">
                                <button type="submit" class="btn-primary flex-1 py-3 rounded-lg text-white font-medium">
                                    إنشاء اشتراك
                                </button>
                                <button type="button" onclick="closeSubscriptionModal()" class="glass-morphism-dark flex-1 py-3 rounded-lg text-white font-medium">
                                    إلغاء
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            `;
            
            // Add modal to page
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Load subscription plans
            loadSubscriptionPlans();
            
            // Handle form submission
            document.getElementById('subscriptionForm').addEventListener('submit', handleSubscriptionSubmit);
        }

        function loadSubscriptionPlans() {
            fetch('/api/subscriptions/plans')
                .then(response => response.json())
                .then(data => {
                    const select = document.querySelector('select[name="plan_id"]');
                    if (data.success && data.plans) {
                        const plans = data.plans || data.data || [];
                        plans.forEach(plan => {
                            const option = document.createElement('option');
                            option.value = plan.id;
                            const sessions = plan.session_count ? `${plan.session_count} جلسة` : 'غير محدود';
                            option.textContent = `${plan.name} - ${plan.price} ج.م (${sessions})`;
                            select.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading plans:', error);
                    showNotification('خطأ في تحميل باقات الاشتراك', 'error');
                });
        }

        function handleSubscriptionSubmit(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            fetch('/admin/users/create-subscription', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('تم إنشاء اشتراك المستخدم بنجاح', 'success');
                    closeSubscriptionModal();
                    
                    // Remove user from pending list
                    const subscriberId = formData.get('subscriber_id');
                    const userCard = document.querySelector(`[data-user-id="${subscriberId}"]`);
                    if (userCard) {
                        userCard.remove();
                    }
                    
                    updateStatistics();
                } else {
                    showNotification(data.message || 'حدث خطأ، يرجى المحاولة مرة أخرى', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('حدث خطأ في الاتصال', 'error');
            });
        }

        function togglePaymentFields() {
            const method = document.getElementById('payment_method').value;
            document.getElementById('transfer_fields').classList.toggle('hidden', method !== 'bank_transfer' && method !== 'instapay' && method !== 'vodafone_cash');
            document.getElementById('cash_fields').classList.toggle('hidden', method !== 'cash');
        }

        function closeSubscriptionModal() {
            const modal = document.getElementById('subscriptionModal');
            if (modal) {
                modal.remove();
            }
        }
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

