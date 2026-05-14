@extends('layouts.app')

@section('title', 'Attendance Scanner')

@section('content')
<div class="container mx-auto p-6">
    <div class="glass-morphism-dark rounded-xl p-6">
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white mb-2">نظام الحضور والانصراف</h2>
            <p class="text-gray-400">استخدم البصمة أو البطاقة لتسجيل الحضور والانصراف</p>
        </div>

        <!-- Scanner Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Fingerprint Scanner -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-white mb-4">ماسح البصمة</h3>
                <div class="bg-gray-800 bg-opacity-50 rounded-lg p-6 text-center">
                    <div class="mb-4">
                        <i class="fas fa-fingerprint text-6xl text-blue-400"></i>
                    </div>
                    <div id="fingerprintStatus" class="text-white mb-4">
                        <p class="text-lg">جاهز للمسح</p>
                        <p class="text-sm text-gray-400">ضع بصمتك على الجهاز</p>
                    </div>
                    <button id="startFingerprintScan" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-fingerprint ml-2"></i>بدء المسح
                    </button>
                </div>
            </div>

            <!-- Card Scanner -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-white mb-4">ماسح البطاقة</h3>
                <div class="bg-gray-800 bg-opacity-50 rounded-lg p-6 text-center">
                    <div class="mb-4">
                        <i class="fas fa-credit-card text-6xl text-green-400"></i>
                    </div>
                    <div id="cardStatus" class="text-white mb-4">
                        <p class="text-lg">جاهز للمسح</p>
                        <p class="text-sm text-gray-400">مرر البطاقة على الجهاز</p>
                    </div>
                    <button id="startCardScan" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-credit-card ml-2"></i>بدء المسح
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-white mb-4">النشاط الأخير</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-white">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="text-right py-3 px-4">الاسم</th>
                            <th class="text-right py-3 px-4">البريد الإلكتروني</th>
                            <th class="text-right py-3 px-4">النوع</th>
                            <th class="text-right py-3 px-4">الوقت</th>
                            <th class="text-right py-3 px-4">الحالة</th>
                        </tr>
                    </thead>
                    <tbody id="recentActivity">
                        <!-- Will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Modal -->
<div id="resultModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="glass-morphism-dark rounded-xl p-6 max-w-md mx-4">
        <div class="text-center">
            <div id="modalIcon" class="mb-4"></div>
            <h3 id="modalTitle" class="text-xl font-bold text-white mb-2"></h3>
            <p id="modalMessage" class="text-gray-300 mb-4"></p>
            <button onclick="closeModal()" class="btn-primary px-6 py-2 rounded-lg text-white font-medium">
                حسناً
            </button>
        </div>
    </div>
</div>

<script>
// Fingerprint Scanner
document.getElementById('startFingerprintScan').addEventListener('click', function() {
    const statusDiv = document.getElementById('fingerprintStatus');
    statusDiv.innerHTML = '<p class="text-lg text-blue-400">جاري المسح...</p><p class="text-sm text-gray-400">انتظر...</p>';
    
    // Simulate fingerprint scanning
    setTimeout(() => {
        // In real implementation, this would connect to fingerprint device
        simulateFingerprintScan();
    }, 2000);
});

// Card Scanner
document.getElementById('startCardScan').addEventListener('click', function() {
    const statusDiv = document.getElementById('cardStatus');
    statusDiv.innerHTML = '<p class="text-lg text-green-400">جاري المسح...</p><p class="text-sm text-gray-400">مرر البطاقة...</p>';
    
    // Simulate card scanning
    setTimeout(() => {
        // In real implementation, this would connect to card reader
        simulateCardScan();
    }, 1500);
});

function simulateFingerprintScan() {
    // Simulate finding a user by fingerprint
    const statusDiv = document.getElementById('fingerprintStatus');
    
    // Mock fingerprint data
    const mockFingerprintId = 'FP001';
    
    // Call API to check in/check out
    fetch('/api/attendance/fingerprint', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            fingerprint_id: mockFingerprintId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showResultModal(true, data.user.name, data.action === 'check_in' ? 'تسجيل الدخول' : 'تسجيل الخروج');
            addActivityRecord(data.user, 'fingerprint', data.action);
        } else {
            showResultModal(false, '', data.message);
        }
        statusDiv.innerHTML = '<p class="text-lg">جاهز للمسح</p><p class="text-sm text-gray-400">ضع بصمتك على الجهاز</p>';
    })
    .catch(error => {
        // Fallback to mock data for demo
        const mockUser = {
            name: 'أحمد محمد',
            email: 'ahmed@example.com',
            action: Math.random() > 0.5 ? 'check_in' : 'check_out'
        };
        
        showResultModal(true, mockUser.name, mockUser.action === 'check_in' ? 'تسجيل الدخول' : 'تسجيل الخروج');
        addActivityRecord(mockUser, 'fingerprint', mockUser.action);
        statusDiv.innerHTML = '<p class="text-lg">جاهز للمسح</p><p class="text-sm text-gray-400">ضع بصمتك على الجهاز</p>';
    });
}

function simulateCardScan() {
    // Simulate finding a user by card
    const statusDiv = document.getElementById('cardStatus');
    
    // Mock card data
    const mockCardId = 'CARD001';
    
    // Call API to check in/check out
    fetch('/api/attendance/scan', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            card_id: mockCardId,
            action: 'auto' // Auto detect check-in or check-out
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showResultModal(true, data.user.name, data.action === 'check_in' ? 'تسجيل الدخول' : 'تسجيل الخروج');
            addActivityRecord(data.user, 'card', data.action);
        } else {
            showResultModal(false, '', data.message);
        }
        statusDiv.innerHTML = '<p class="text-lg">جاهز للمسح</p><p class="text-sm text-gray-400">مرر البطاقة على الجهاز</p>';
    })
    .catch(error => {
        // Fallback to mock data for demo
        const mockUser = {
            name: 'محمد علي',
            email: 'mohammed@example.com',
            action: Math.random() > 0.5 ? 'check_in' : 'check_out'
        };
        
        showResultModal(true, mockUser.name, mockUser.action === 'check_in' ? 'تسجيل الدخول' : 'تسجيل الخروج');
        addActivityRecord(mockUser, 'card', mockUser.action);
        statusDiv.innerHTML = '<p class="text-lg">جاهز للمسح</p><p class="text-sm text-gray-400">مرر البطاقة على الجهاز</p>';
    });
}

function showResultModal(success, userName, action) {
    const modal = document.getElementById('resultModal');
    const icon = document.getElementById('modalIcon');
    const title = document.getElementById('modalTitle');
    const message = document.getElementById('modalMessage');
    
    if (success) {
        icon.innerHTML = '<i class="fas fa-check-circle text-5xl text-green-400"></i>';
        title.textContent = 'نجح!';
        message.textContent = `${userName} - ${action} بنجاح`;
    } else {
        icon.innerHTML = '<i class="fas fa-times-circle text-5xl text-red-400"></i>';
        title.textContent = 'خطأ!';
        message.textContent = action;
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Auto close after 3 seconds
    setTimeout(() => {
        closeModal();
    }, 3000);
}

function closeModal() {
    const modal = document.getElementById('resultModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function addActivityRecord(user, type, action) {
    const tbody = document.getElementById('recentActivity');
    const row = document.createElement('tr');
    row.className = 'border-b border-gray-700';
    
    const typeIcon = type === 'fingerprint' ? 'fa-fingerprint text-blue-400' : 'fa-credit-card text-green-400';
    const actionText = action === 'check_in' ? 'دخول' : 'خروج';
    const actionColor = action === 'check_in' ? 'text-green-400' : 'text-red-400';
    
    row.innerHTML = `
        <td class="py-3 px-4">${user.name}</td>
        <td class="py-3 px-4">${user.email}</td>
        <td class="py-3 px-4"><i class="fas ${typeIcon}"></i></td>
        <td class="py-3 px-4">${new Date().toLocaleTimeString('ar-SA')}</td>
        <td class="py-3 px-4"><span class="${actionColor}">${actionText}</span></td>
    `;
    
    // Add to top of table
    tbody.insertBefore(row, tbody.firstChild);
    
    // Keep only last 10 records
    while (tbody.children.length > 10) {
        tbody.removeChild(tbody.lastChild);
    }
}

// Load recent activity on page load
document.addEventListener('DOMContentLoaded', function() {
    fetch('/api/attendance/today')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.data.attendances.forEach(attendance => {
                    const user = attendance.user;
                    const action = attendance.check_out_time ? 'check_out' : 'check_in';
                    addActivityRecord(user, 'card', action);
                });
            }
        })
        .catch(error => {
            console.log('Could not load recent activity');
        });
});
</script>
@endsection
