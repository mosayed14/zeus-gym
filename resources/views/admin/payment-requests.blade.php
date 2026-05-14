<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات الدفع - Zeus Gym</title>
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
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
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
        
        .payment-card {
            transition: all 0.3s ease;
        }
        
        .payment-card:hover {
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
        
        .image-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .image-modal.active {
            display: flex;
        }
        
        .payment-modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }
        
        .payment-modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .payment-modal-content {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .input-glass:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
        }
        
        .select-glass {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }
        
        .select-glass:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #3b82f6;
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
        }
        
        .select-glass option {
            background: rgba(0, 0, 0, 0.9);
            color: white;
            border: none;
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
                <a href="{{ url('/account') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-arrow-left ml-2"></i>العودة للحساب
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold gradient-text mb-2">طلبات الدفع</h2>
            <p class="text-gray-400">مراجعة والموافقة على طلبات الدفع من الأعضاء</p>
        </div>

        <!-- Stats and Actions -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-yellow-400 mb-2">{{ $payments->count() }}</div>
                <p class="text-gray-400">في انتظار المراجعة</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-green-400 mb-2">24</div>
                <p class="text-gray-400">مدفوعات اليوم</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-blue-400 mb-2">15,600 ج.م</div>
                <p class="text-gray-400">إجمالي اليوم</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <div class="text-3xl font-bold text-purple-400 mb-2">89%</div>
                <p class="text-gray-400">معدل الموافقة</p>
            </div>
            <div class="glass-morphism-dark rounded-xl p-6 text-center">
                <button onclick="showAddPaymentModal()" class="btn-primary w-full py-3 px-4 rounded-lg text-white font-medium">
                    <i class="fas fa-plus ml-2"></i>إضافة دفع جديد
                </button>
            </div>
        </div>

        <!-- Payment Requests -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @forelse($payments as $payment)
            <div class="payment-card glass-morphism-dark rounded-xl p-6">
                <!-- User Info -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center ml-3">
                            <i class="fas fa-user text-blue-400"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-medium">{{ $payment->user->name }}</h4>
                            <p class="text-gray-400 text-sm">{{ $payment->user->email }}</p>
                        </div>
                    </div>
                    <span class="status-badge status-pending">في انتظار</span>
                </div>

                <!-- Payment Details -->
                <div class="space-y-3 mb-4">
                    <div class="flex justify-between">
                        <span class="text-gray-400">المبلغ:</span>
                        <span class="text-white font-bold">{{ $payment->amount }} ج.م</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">طريقة الدفع:</span>
                        <span class="text-white">
                            @switch($payment->payment_method)
                                @case('bank_transfer')
                                    تحويل بنكي
                                    @break
                                @case('instapay')
                                    انستا باي
                                    @break
                                @case('vodafone_cash')
                                    فودافون كاش
                                    @break
                                @case('cash')
                                    نقدي
                                    @break
                            @endswitch
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">التاريخ:</span>
                        <span class="text-white">{{ $payment->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    @if($payment->notes)
                    <div>
                        <span class="text-gray-400">ملاحظات:</span>
                        <p class="text-white text-sm mt-1">{{ $payment->notes }}</p>
                    </div>
                    @endif
                </div>

                <!-- Screenshot -->
                @if($payment->payment_screenshot)
                <div class="mb-4">
                    <p class="text-gray-400 text-sm mb-2">صورة الإيصال:</p>
                    <div class="relative">
                        <img src="{{ asset('storage/' . $payment->payment_screenshot) }}" 
                             alt="Payment Screenshot" 
                             class="rounded-lg w-full h-48 object-cover cursor-pointer"
                             onclick="openImageModal('{{ asset('storage/' . $payment->payment_screenshot) }}')">
                        <button onclick="openImageModal('{{ asset('storage/' . $payment->payment_screenshot) }}')" 
                                class="absolute top-2 left-2 bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-blue-600">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex gap-3">
                    <form action="{{ route('payment.approve', $payment->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="btn-success w-full py-2 px-4 rounded-lg text-white font-medium"
                                onclick="return confirm('هل أنت متأكد من قبول هذا الدفع؟')">
                            <i class="fas fa-check ml-2"></i>قبول
                        </button>
                    </form>
                    <form action="{{ route('payment.reject', $payment->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="btn-danger w-full py-2 px-4 rounded-lg text-white font-medium"
                                onclick="return confirm('هل أنت متأكد من رفض هذا الدفع؟')">
                            <i class="fas fa-times ml-2"></i>رفض
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                <p class="text-gray-400 text-xl">لا توجد طلبات دفع في انتظار المراجعة</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="image-modal">
        <div class="relative">
            <img id="modalImage" src="" alt="Full size screenshot" class="max-w-full max-h-screen rounded-lg">
            <button onclick="closeImageModal()" 
                    class="absolute top-4 right-4 bg-red-500 text-white rounded-full w-10 h-10 flex items-center justify-center hover:bg-red-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <!-- Edit Payment Modal -->
    <div id="editPaymentModal" class="payment-modal">
        <div class="payment-modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">تعديل بيانات الدفع</h3>
                <button onclick="closePaymentModal('editPaymentModal')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editPaymentForm" class="space-y-4">
                <input type="hidden" id="editPaymentId" name="payment_id">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">المبلغ</label>
                    <input type="number" name="amount" step="0.01" required class="input-glass w-full px-4 py-3 rounded-lg text-white">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">طريقة الدفع</label>
                    <select name="payment_method" class="select-glass w-full px-4 py-3 rounded-lg text-white">
                        <option value="bank_transfer">تحويل بنكي</option>
                        <option value="instapay">انستا باي</option>
                        <option value="vodafone_cash">فودافون كاش</option>
                        <option value="cash">نقدي</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات</label>
                    <textarea name="notes" rows="3" class="input-glass w-full px-4 py-3 rounded-lg text-white"></textarea>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <button type="submit" class="btn-primary flex-1 py-3 rounded-lg text-white font-medium">
                        حفظ التغييرات
                    </button>
                    <button type="button" onclick="closePaymentModal('editPaymentModal')" class="glass-morphism-dark flex-1 py-3 rounded-lg text-white font-medium">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Payment Modal -->
    <div id="addPaymentModal" class="payment-modal">
        <div class="payment-modal-content p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">إضافة دفع جديد</h3>
                <button onclick="closePaymentModal('addPaymentModal')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="addPaymentForm" class="space-y-4">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">المستخدم</label>
                    <select name="user_id" class="select-glass w-full px-4 py-3 rounded-lg text-white" required>
                        <option value="">اختر المستخدم</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">المبلغ</label>
                    <input type="number" name="amount" step="0.01" required class="input-glass w-full px-4 py-3 rounded-lg text-white">
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">طريقة الدفع</label>
                    <select name="payment_method" class="select-glass w-full px-4 py-3 rounded-lg text-white">
                        <option value="bank_transfer">تحويل بنكي</option>
                        <option value="instapay">انستا باي</option>
                        <option value="vodafone_cash">فودافون كاش</option>
                        <option value="cash">نقدي</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات</label>
                    <textarea name="notes" rows="3" class="input-glass w-full px-4 py-3 rounded-lg text-white"></textarea>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <button type="submit" class="btn-primary flex-1 py-3 rounded-lg text-white font-medium">
                        إضافة الدفع
                    </button>
                    <button type="button" onclick="closePaymentModal('addPaymentModal')" class="glass-morphism-dark flex-1 py-3 rounded-lg text-white font-medium">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('imageModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Edit payment function
        function editPayment(paymentId, amount, paymentMethod, notes) {
            document.getElementById('editPaymentId').value = paymentId;
            document.querySelector('#editPaymentForm input[name="amount"]').value = amount;
            document.querySelector('#editPaymentForm select[name="payment_method"]').value = paymentMethod;
            document.querySelector('#editPaymentForm textarea[name="notes"]').value = notes;
            document.getElementById('editPaymentModal').classList.add('show');
        }

        // Show add payment modal
        function showAddPaymentModal() {
            document.getElementById('addPaymentModal').classList.add('show');
        }

        // Close payment modal
        function closePaymentModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        // Handle edit payment form submission
        document.getElementById('editPaymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const paymentId = formData.get('payment_id');
            
            fetch(`/admin/edit-payment/${paymentId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم تحديث بيانات الدفع بنجاح');
                    closePaymentModal('editPaymentModal');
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

        // Handle add payment form submission
        document.getElementById('addPaymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('/admin/add-payment', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم إضافة الدفع بنجاح');
                    closePaymentModal('addPaymentModal');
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
        document.querySelectorAll('.payment-modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
                document.querySelectorAll('.payment-modal.show').forEach(modal => {
                    modal.classList.remove('show');
                });
            }
        });

        // Close modal on background click
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

