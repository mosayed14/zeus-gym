<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إدارة البطاقات - Zeus Gym</title>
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

        .user-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .user-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.3);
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

        .search-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: #3b82f6;
            background: rgba(255, 255, 255, 0.08);
            outline: none;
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
                            <i class="fas fa-id-card text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">Zeus Gym</h1>
                            <p class="text-gray-400 text-sm">إدارة البطاقات والهويات</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <a href="{{ route('admin.command-center') }}" class="text-gray-400 hover:text-white">
                            <i class="fas fa-tachometer-alt ml-2"></i>
                            مركز القيادة
                        </a>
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
                <h2 class="text-3xl font-bold text-white mb-2">إدارة البطاقات والهويات</h2>
                <p class="text-gray-400">إدارة وتعيين بطاقات وبصمات الأصابع للمستخدمين</p>
            </div>

            <!-- Search Bar -->
            <div class="glass-morphism rounded-xl p-6 mb-8">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <div class="flex-1">
                        <input 
                            type="text" 
                            id="searchInput" 
                            placeholder="ابحث بالبطاقة أو بصمة الإصبع..."
                            class="search-input w-full px-4 py-3 rounded-lg text-white placeholder-gray-400"
                            onkeyup="handleSearch(event)"
                        >
                    </div>
                    <button onclick="clearSearch()" class="glass-morphism px-6 py-3 rounded-lg text-white hover:bg-gray-700">
                        <i class="fas fa-times ml-2"></i>
                        مسح
                    </button>
                    <button onclick="refreshData()" class="glass-morphism px-6 py-3 rounded-lg text-white hover:bg-gray-700">
                        <i class="fas fa-sync ml-2"></i>
                        تحديث
                    </button>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="user-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">إجمالي المستخدمين</h3>
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                    <div id="totalUsers" class="text-3xl font-bold text-blue-400">-</div>
                    <div class="text-sm text-gray-400">مستخدم مسجل</div>
                </div>

                <div class="user-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">بطاقات الأعضاء</h3>
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-id-card text-white text-xl"></i>
                        </div>
                    </div>
                    <div id="subscriberCards" class="text-3xl font-bold text-green-400">-</div>
                    <div class="text-sm text-gray-400">بطاقة معينة</div>
                </div>

                <div class="user-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">بصمات الأعضاء</h3>
                        <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-fingerprint text-white text-xl"></i>
                        </div>
                    </div>
                    <div id="subscriberFingerprints" class="text-3xl font-bold text-purple-400">-</div>
                    <div class="text-sm text-gray-400">بصمة معينة</div>
                </div>

                <div class="user-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">بطاقات الموظفين</h3>
                        <div class="w-12 h-12 bg-yellow-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-id-badge text-white text-xl"></i>
                        </div>
                    </div>
                    <div id="staffCards" class="text-3xl font-bold text-yellow-400">-</div>
                    <div class="text-sm text-gray-400">بطاقة معينة</div>
                </div>

                <div class="user-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">بصمات الموظفين</h3>
                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-fingerprint text-white text-xl"></i>
                        </div>
                    </div>
                    <div id="staffFingerprints" class="text-3xl font-bold text-red-400">-</div>
                    <div class="text-sm text-gray-400">بصمة معينة</div>
                </div>
            </div>

            <!-- Users List -->
            <div class="glass-morphism rounded-xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold text-white">قائمة المستخدمين</h3>
                    <div class="flex space-x-2 space-x-reverse">
                        <button onclick="exportData()" class="glass-morphism px-4 py-2 rounded-lg text-white text-sm hover:bg-gray-700">
                            <i class="fas fa-download ml-2"></i>
                            تصدير
                        </button>
                        <button onclick="printData()" class="glass-morphism px-4 py-2 rounded-lg text-white text-sm hover:bg-gray-700">
                            <i class="fas fa-print ml-2"></i>
                            طباعة
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <div class="table-responsive"><table class="w-full">
                        <thead class="text-right text-gray-400 border-b border-gray-700">
                            <tr>
                                <th class="pb-3 text-sm">الاسم</th>
                                <th class="pb-3 text-sm">البريد الإلكتروني</th>
                                <th class="pb-3 text-sm">الهاتف</th>
                                <th class="pb-3 text-sm">النوع</th>
                                <th class="pb-3 text-sm">رقم الموظف</th>
                                <th class="pb-3 text-sm">رقم البطاقة</th>
                                <th class="pb-3 text-sm">بصمة الإصبع</th>
                                <th class="pb-3 text-sm">الوجه</th>
                                <th class="pb-3 text-sm">الحالة</th>
                                <th class="pb-3 text-sm">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody" class="text-white">
                            <!-- Users will be populated here by JavaScript -->
                        </tbody>
                    </table></div>
                </div>
            </div>
        </main>
    </div>

    <!-- User Details Modal -->
    <div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="glass-morphism rounded-2xl p-8 max-w-2xl w-full mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-semibold text-white">تفاصيل المستخدم</h3>
                <button onclick="closeUserModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div id="userDetails" class="space-y-4">
                <!-- User details will be populated here -->
            </div>

            <div class="flex justify-between items-center mt-6">
                <div class="space-x-2 space-x-reverse">
                    <button onclick="generateQRCode()" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-white">
                        <i class="fas fa-qrcode ml-2"></i>
                        إنشاء QR Code
                    </button>
                    <button onclick="printCard()" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg text-white">
                        <i class="fas fa-print ml-2"></i>
                        طباعة البطاقة
                    </button>
                </div>
                <button onclick="closeUserModal()" class="glass-morphism px-4 py-2 rounded-lg text-white hover:bg-gray-700">
                    إغلاق
                </button>
            </div>
        </div>
    </div>

    <script>
        let allUsers = [];
        let filteredUsers = [];
        let selectedUser = null;

        // Load initial data
        document.addEventListener('DOMContentLoaded', function() {
            loadUsers();
            loadStats();
        });

        function loadUsers() {
            fetch('/admin/card-management/stats')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        allUsers = data.users || [];
                        filteredUsers = [...allUsers];
                        renderUsersTable();
                        updateStats();
                    }
                })
                .catch(error => {
                    console.error('Error loading users:', error);
                });
        }

        function loadStats() {
            fetch('/admin/card-management/stats')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateStatsDisplay(data.stats);
                    }
                })
                .catch(error => {
                    console.error('Error loading stats:', error);
                });
        }

        function updateStatsDisplay(stats) {
            document.getElementById('totalUsers').textContent = stats.total_users || 0;
            document.getElementById('subscriberCards').textContent = stats.subscribers_with_cards || 0;
            document.getElementById('subscriberFingerprints').textContent = stats.subscribers_with_fingerprints || 0;
            document.getElementById('staffCards').textContent = stats.staff_with_cards || 0;
            document.getElementById('staffFingerprints').textContent = stats.staff_with_fingerprints || 0;
        }

        function renderUsersTable() {
            const tbody = document.getElementById('usersTableBody');
            tbody.innerHTML = '';

            filteredUsers.forEach(user => {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-800 hover:bg-gray-800 hover:bg-opacity-30';
                row.innerHTML = `
                    <td class="py-3 font-medium">${user.name}</td>
                    <td class="py-3">${user.email}</td>
                    <td class="py-3">${user.phone}</td>
                    <td class="py-3">
                        <span class="badge-${user.type === 'subscriber' ? 'status' : 'warning'} px-2 py-1 rounded-full text-xs">
                            ${user.type === 'subscriber' ? 'عضو' : 'موظف'}
                        </span>
                    </td>
                    <td class="py-3">${user.employee_id || 'N/A'}</td>
                    <td class="py-3">
                        ${user.card_id ? 
                            `<span class="badge-status px-2 py-1 rounded-full text-xs">${user.card_id}</span>` : 
                            '<span class="text-gray-500">غير معين</span>'
                        }
                    </td>
                    <td class="py-3">
                        ${user.fingerprint_id ? 
                            `<span class="badge-status px-2 py-1 rounded-full text-xs">${user.fingerprint_id}</span>` : 
                            '<span class="text-gray-500">غير معين</span>'
                        }
                    </td>
                    <td class="py-3">
                        ${user.face_id ? 
                            `<span class="badge-status px-2 py-1 rounded-full text-xs">${user.face_id}</span>` : 
                            '<span class="text-gray-500">غير معين</span>'
                        }
                    </td>
                    <td class="py-3">
                        <span class="badge-${user.status === 'active' ? 'status' : 'warning'} px-2 py-1 rounded-full text-xs">
                            ${user.status === 'active' ? 'نشط' : user.status}
                        </span>
                    </td>
                    <td class="py-3">
                        <div class="flex space-x-2 space-x-reverse">
                            <button onclick="editUser(${user.id})" class="bg-blue-600 hover:bg-blue-700 px-2 py-1 rounded text-white text-xs">
                                تعديل
                            </button>
                            <button onclick="viewUser(${user.id})" class="bg-green-600 hover:bg-green-700 px-2 py-1 rounded text-white text-xs">
                                عرض
                            </button>
                            <button onclick="generateQRCode(${user.id})" class="bg-purple-600 hover:bg-purple-700 px-2 py-1 rounded text-white text-xs">
                                QR
                            </button>
                        </div>
                    </td>
                `;
                row.onclick = () => viewUser(user.id);
                tbody.appendChild(row);
            });
        }

        function handleSearch(event) {
            const searchTerm = event.target.value.toLowerCase();
            
            if (searchTerm === '') {
                filteredUsers = [...allUsers];
            } else {
                filteredUsers = allUsers.filter(user => 
                    user.name.toLowerCase().includes(searchTerm) ||
                    user.email.toLowerCase().includes(searchTerm) ||
                    user.phone.includes(searchTerm) ||
                    (user.card_id && user.card_id.toLowerCase().includes(searchTerm)) ||
                    (user.fingerprint_id && user.fingerprint_id.toLowerCase().includes(searchTerm)) ||
                    (user.face_id && user.face_id.toLowerCase().includes(searchTerm)) ||
                    (user.employee_id && user.employee_id.toLowerCase().includes(searchTerm))
                );
            }
            
            renderUsersTable();
        }

        function clearSearch() {
            document.getElementById('searchInput').value = '';
            filteredUsers = [...allUsers];
            renderUsersTable();
        }

        function refreshData() {
            loadUsers();
        }

        function viewUser(userId) {
            const user = allUsers.find(u => u.id === userId);
            if (user) {
                selectedUser = user;
                showUserModal(user);
            }
        }

        function editUser(userId) {
            // This would open an edit modal or navigate to edit page
            alert('وظيفة التعديل قيد التطوير');
        }

        function showUserModal(user) {
            const modal = document.getElementById('userModal');
            const details = document.getElementById('userDetails');
            
            details.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">الاسم الكامل</label>
                        <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded">${user.name}</p>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">البريد الإلكتروني</label>
                        <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded">${user.email}</p>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">الهاتف</label>
                        <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded">${user.phone}</p>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">النوع</label>
                        <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded">
                            <span class="badge-${user.type === 'subscriber' ? 'status' : 'warning'} px-2 py-1 rounded-full text-xs">
                                ${user.type === 'subscriber' ? 'عضو' : 'موظف'}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">رقم الموظف</label>
                        <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded">${user.employee_id || 'N/A'}</p>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">رقم البطاقة</label>
                        <div class="flex items-center space-x-2 space-x-reverse">
                            <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded flex-1">
                                ${user.card_id || 'غير معين'}
                            </p>
                            <button onclick="updateCardId(${user.id})" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white text-sm">
                                تعيين
                            </button>
                            ${user.card_id ? `<button onclick="removeCardId(${user.id})" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white text-sm">
                                حذف
                            </button>` : ''}
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">بصمة الإصبع</label>
                        <div class="flex items-center space-x-2 space-x-reverse">
                            <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded flex-1">
                                ${user.fingerprint_id || 'غير معين'}
                            </p>
                            <button onclick="updateFingerprintId(${user.id})" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white text-sm">
                                تعيين
                            </button>
                            ${user.fingerprint_id ? `<button onclick="removeFingerprintId(${user.id})" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white text-sm">
                                حذف
                            </button>` : ''}
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">الوجه</label>
                        <div class="flex items-center space-x-2 space-x-reverse">
                            <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded flex-1">
                                ${user.face_id || 'غير معين'}
                            </p>
                            <button onclick="updateFaceId(${user.id})" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white text-sm">
                                تعيين
                            </button>
                            ${user.face_id ? `<button onclick="removeFaceId(${user.id})" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white text-sm">
                                حذف
                            </button>` : ''}
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">الحالة</label>
                        <p class="text-white bg-gray-800 bg-opacity-50 px-3 py-2 rounded">
                            <span class="badge-${user.status === 'active' ? 'status' : 'warning'} px-2 py-1 rounded-full text-xs">
                                ${user.status === 'active' ? 'نشط' : user.status}
                            </span>
                        </p>
                    </div>
                </div>
            `;
            
            modal.classList.remove('hidden');
        }

        function closeUserModal() {
            document.getElementById('userModal').classList.add('hidden');
            selectedUser = null;
        }

        function updateCardId(userId) {
            const cardId = prompt('أدخل رقم البطاقة:');
            if (cardId) {
                fetch(`/admin/card-management/update-card-id/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        card_id: cardId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم تحديث رقم البطاقة بنجاح');
                        loadUsers();
                        closeUserModal();
                    } else {
                        alert('فشل في تحديث رقم البطاقة: ' + data.message);
                    }
                });
            }
        }

        function updateFingerprintId(userId) {
            const fingerprintId = prompt('أدخل بصمة الإصبع:');
            if (fingerprintId) {
                fetch(`/admin/card-management/update-fingerprint-id/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        fingerprint_id: fingerprintId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم تحديث بصمة الإصبع بنجاح');
                        loadUsers();
                        closeUserModal();
                    } else {
                        alert('فشل في تحديث بصمة الإصبع: ' + data.message);
                    }
                });
            }
        }

        function updateFaceId(userId) {
            const faceId = prompt('أدخل معرف الوجه:');
            if (faceId) {
                fetch(`/admin/card-management/update-face-id/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        face_id: faceId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم تحديث معرف الوجه بنجاح');
                        loadUsers();
                        closeUserModal();
                    } else {
                        alert('فشل في تحديث معرف الوجه: ' + data.message);
                    }
                });
            }
        }

        function removeCardId(userId) {
            if (confirm('هل أنت متأكد من حذف رقم البطاقة؟')) {
                fetch(`/admin/card-management/remove-card-id/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف رقم البطاقة بنجاح');
                        loadUsers();
                        closeUserModal();
                    } else {
                        alert('فشل في حذف رقم البطاقة: ' + data.message);
                    }
                });
            }
        }

        function removeFingerprintId(userId) {
            if (confirm('هل أنت متأكد من حذف بصمة الإصبع؟')) {
                fetch(`/admin/card-management/remove-fingerprint-id/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف بصمة الإصبع بنجاح');
                        loadUsers();
                        closeUserModal();
                    } else {
                        alert('فشل في حذف بصمة الإصبع: ' + data.message);
                    }
                });
            }
        }

        function generateQRCode(userId) {
            fetch(`/admin/card-management/generate-qr/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم إنشاء QR Code بنجاح');
                    // Here you could display the QR code in a modal
                } else {
                    alert('فشل في إنشاء QR Code: ' + data.message);
                }
            });
        }

        function exportData() {
            // Create CSV export
            const headers = ['Name', 'Email', 'Phone', 'Type', 'Employee ID', 'Card ID', 'Fingerprint ID', 'Face ID', 'Status'];
            const rows = filteredUsers.map(user => [
                user.name,
                user.email,
                user.phone,
                user.type,
                user.employee_id || '',
                user.card_id || '',
                user.fingerprint_id || '',
                user.face_id || '',
                user.status
            ]);
            
            const csv = [headers, ...rows].map(row => row.join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', 'card-management.csv');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        function printData() {
            window.print();
        }

        // Auto-refresh every 30 seconds
        setInterval(() => {
            loadStats();
        }, 30000);
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

