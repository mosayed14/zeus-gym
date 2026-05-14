<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>الدفع - Zeus Gym</title>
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
        
        .payment-method {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .payment-method:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
        }
        
        .payment-method.selected {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }
        
        .upload-area {
            border: 2px dashed rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .upload-area:hover {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.05);
        }
        
        .upload-area.dragover {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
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

    <!-- Payment Content -->
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="glass-morphism-dark rounded-2xl p-8 w-full max-w-2xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 mb-4">
                    <i class="fas fa-credit-card text-white text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold gradient-text mb-2">إتمام الدفع</h2>
                <p class="text-gray-400">اختر طريقة الدفع المناسبة لك</p>
            </div>

            <!-- Booking Summary -->
            @if(request('booking_id'))
            <div class="glass-morphism-dark rounded-xl p-6 mb-6">
                <h3 class="text-xl font-semibold text-white mb-4">تفاصيل الحجز</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-400">الفصل:</span>
                        <span class="text-white">{{ request('class_name') ?? 'CrossFit Training' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">التاريخ:</span>
                        <span class="text-white">{{ request('class_date') ?? '2026-05-06' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">الوقت:</span>
                        <span class="text-white">{{ request('class_time') ?? '9:00 ص' }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold">
                        <span class="text-gray-400">المبلغ:</span>
                        <span class="text-blue-400">{{ request('amount') ?? '150' }} ج.م</span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Payment Form -->
            <form action="{{ route('payment.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <!-- Payment Methods -->
                <div>
                    <h3 class="text-xl font-semibold text-white mb-4">اختر طريقة الدفع</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Bank Transfer -->
                        <div class="payment-method glass-morphism-dark rounded-lg p-4 text-center" onclick="selectPayment('bank_transfer')">
                            <div class="w-16 h-16 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-university text-blue-400 text-2xl"></i>
                            </div>
                            <h4 class="text-white font-medium mb-2">تحويل بنكي</h4>
                            <p class="text-gray-400 text-sm">تحويل مباشر للحساب البنكي</p>
                            <div class="mt-3 text-xs text-gray-500">
                                <p>الحساب: 123456789</p>
                                <p>بنك: القاهرة</p>
                            </div>
                        </div>

                        <!-- Instapay -->
                        <div class="payment-method glass-morphism-dark rounded-lg p-4 text-center" onclick="selectPayment('instapay')">
                            <div class="w-16 h-16 bg-green-500 bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-mobile-alt text-green-400 text-2xl"></i>
                            </div>
                            <h4 class="text-white font-medium mb-2">انستا باي</h4>
                            <p class="text-gray-400 text-sm">الدفع عبر انستا باي</p>
                            <div class="mt-3 text-xs text-gray-500">
                                <p>@zeusgym_payment</p>
                                <p>رقم: 01012345678</p>
                            </div>
                        </div>

                        <!-- Vodafone Cash -->
                        <div class="payment-method glass-morphism-dark rounded-lg p-4 text-center" onclick="selectPayment('vodafone_cash')">
                            <div class="w-16 h-16 bg-red-500 bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-wifi text-red-400 text-2xl"></i>
                            </div>
                            <h4 class="text-white font-medium mb-2">فودافون كاش</h4>
                            <p class="text-gray-400 text-sm">الدفع عبر فودافون كاش</p>
                            <div class="mt-3 text-xs text-gray-500">
                                <p>رقم: 01098765432</p>
                                <p>خدمة: 858</p>
                            </div>
                        </div>

                        <!-- Cash -->
                        <div class="payment-method glass-morphism-dark rounded-lg p-4 text-center" onclick="selectPayment('cash')">
                            <div class="w-16 h-16 bg-yellow-500 bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-money-bill-wave text-yellow-400 text-2xl"></i>
                            </div>
                            <h4 class="text-white font-medium mb-2">نقدي</h4>
                            <p class="text-gray-400 text-sm">الدفع نقداً في النادي</p>
                            <div class="mt-3 text-xs text-gray-500">
                                <p>الاستلام: Reception</p>
                                <p>وقت العمل: 8ص - 10م</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hidden Payment Method Input -->
                <input type="hidden" name="payment_method" id="payment_method" required>

                <!-- Screenshot Upload -->
                <div id="screenshot_section" class="hidden">
                    <h3 class="text-xl font-semibold text-white mb-4">ارفق صورة إيصال الدفع</h3>
                    <div class="upload-area rounded-lg p-8 text-center" id="upload_area">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-400 mb-2">اسحب وأفلت الصورة هنا أو</p>
                        <label class="btn-primary inline-block px-4 py-2 rounded-lg text-white cursor-pointer">
                            اختر ملف
                            <input type="file" name="payment_screenshot" id="payment_screenshot" accept="image/*" class="hidden" onchange="handleFileSelect(event)">
                        </label>
                        <p class="text-gray-500 text-sm mt-2">PNG, JPG حتى 5MB</p>
                    </div>
                    
                    <!-- Preview -->
                    <div id="preview_section" class="hidden mt-4">
                        <div class="relative inline-block">
                            <img id="preview_image" src="" alt="Preview" class="rounded-lg max-w-full h-auto">
                            <button type="button" onclick="removeImage()" class="absolute top-2 left-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات (اختياري)</label>
                    <textarea name="notes" rows="3" class="glass-morphism-dark w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500" placeholder="أي ملاحظات إضافية عن الدفع..."></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submit_btn" class="btn-primary w-full py-3 px-4 rounded-lg text-white font-medium" disabled>
                    <i class="fas fa-lock ml-2"></i>
                    إرسال طلب الدفع
                </button>
            </form>

            <!-- Instructions -->
            <div class="mt-8 p-4 bg-yellow-500 bg-opacity-10 border border-yellow-500 border-opacity-30 rounded-lg">
                <h4 class="text-yellow-400 font-medium mb-2">
                    <i class="fas fa-info-circle ml-2"></i>تعليمات الدفع
                </h4>
                <ul class="text-gray-300 text-sm space-y-1">
                    <li>• اختر طريقة الدفع المناسبة لك</li>
                    <li>• قم بعملية الدفع باستخدام البيانات المذكورة</li>
                    <li>• ارفق صورة واضحة لإيصال الدفع</li>
                    <li>• سيتم مراجعة طلبك من قبل الإدارة</li>
                    <li>• ستصلك إشعار عند قبول أو رفض الدفع</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        let selectedPayment = null;

        function selectPayment(method) {
            // Remove previous selection
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Add selection to clicked method
            event.currentTarget.classList.add('selected');
            
            // Update hidden input
            document.getElementById('payment_method').value = method;
            selectedPayment = method;
            
            // Show screenshot section
            document.getElementById('screenshot_section').classList.remove('hidden');
            
            // Enable submit button
            document.getElementById('submit_btn').disabled = false;
        }

        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('حجم الملف يجب أن لا يتجاوز 5MB');
                    event.target.value = '';
                    return;
                }
                
                if (!file.type.startsWith('image/')) {
                    alert('يرجى اختيار ملف صورة');
                    event.target.value = '';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview_image').src = e.target.result;
                    document.getElementById('preview_section').classList.remove('hidden');
                    document.getElementById('upload_area').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        function removeImage() {
            document.getElementById('payment_screenshot').value = '';
            document.getElementById('preview_section').classList.add('hidden');
            document.getElementById('upload_area').classList.remove('hidden');
        }

        // Drag and drop
        const uploadArea = document.getElementById('upload_area');
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('payment_screenshot').files = files;
                handleFileSelect({ target: { files: files } });
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            if (!selectedPayment) {
                e.preventDefault();
                alert('يرجى اختيار طريقة الدفع');
                return;
            }
            
            // Skip screenshot requirement for cash payments
            if (selectedPayment !== 'cash') {
                const screenshot = document.getElementById('payment_screenshot').files[0];
                if (!screenshot) {
                    e.preventDefault();
                    alert('يرجى إرفاق صورة إيصال الدفع');
                    return;
                }
            }
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

