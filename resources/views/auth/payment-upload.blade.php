<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تحميل صورة الدفع - Zeus Gym</title>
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

        .gradient-text {
            background: linear-gradient(135deg, #3b82f6, #1e40af, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
        }

        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .input-glass:focus {
            border-color: #3b82f6;
            background: rgba(255, 255, 255, 0.08);
            outline: none;
        }

        .payment-method-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .payment-method-card:hover {
            transform: translateY(-2px);
            border-color: rgba(59, 130, 246, 0.3);
        }

        .payment-method-card.selected {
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
<body class="bg-gray-900 text-white">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-2xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-dumbbell text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold gradient-text mb-2">Zeus Gym</h1>
                <p class="text-gray-400">أكمل عملية التسجيل بتحميل صورة الدفع</p>
            </div>

            <!-- Progress Steps -->
            <div class="flex justify-center mb-8">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-sm font-medium text-white">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="w-16 h-1 bg-green-500"></div>
                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-sm font-medium text-white">
                        2
                    </div>
                    <div class="w-16 h-1 bg-gray-600"></div>
                    <div class="w-8 h-8 rounded-full bg-gray-600 flex items-center justify-center text-sm font-medium">
                        3
                    </div>
                </div>
            </div>

            <!-- Payment Upload Form -->
            <div class="glass-morphism rounded-2xl p-8">
                <!-- Plan Summary -->
                <div class="bg-blue-500 bg-opacity-10 border border-blue-500 border-opacity-30 rounded-xl p-6 mb-6">
                    <h3 class="text-lg font-semibold text-white mb-3">ملخص الطلب</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-300">خطة الاشتراك:</span>
                            <span class="text-white font-medium">{{ $plan->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-300">المبلغ:</span>
                            <span class="text-blue-400 font-bold text-lg">{{ number_format($plan->price) }} ج.م</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-300">رقم الطلب:</span>
                            <span class="text-white font-medium">#{{ $payment->id }}</span>
                        </div>
                    </div>
                </div>

                <form id="paymentForm" class="space-y-6">
                    @csrf
                    
                    <!-- Payment Method Selection -->
                    <div>
                        <h3 class="text-lg font-semibold text-white mb-4">اختر طريقة الدفع</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="payment-method-card rounded-xl p-4 text-center" onclick="selectPaymentMethod('bank_transfer', this)">
                                <i class="fas fa-university text-3xl text-blue-400 mb-2"></i>
                                <p class="text-white font-medium">تحويل بنكي</p>
                            </div>
                            <div class="payment-method-card rounded-xl p-4 text-center" onclick="selectPaymentMethod('instapay', this)">
                                <i class="fas fa-mobile-alt text-3xl text-green-400 mb-2"></i>
                                <p class="text-white font-medium">انستا باي</p>
                            </div>
                            <div class="payment-method-card rounded-xl p-4 text-center" onclick="selectPaymentMethod('vodafone_cash', this)">
                                <i class="fas fa-wallet text-3xl text-red-400 mb-2"></i>
                                <p class="text-white font-medium">فودافون كاش</p>
                            </div>
                        </div>
                        <input type="hidden" name="payment_method" id="selectedPaymentMethod" required>
                    </div>

                    <!-- Payment Details -->
                    <div id="paymentDetails" class="space-y-4 hidden">
                        @if($payment->subscriptionPlan->price > 0)
                            <div class="bg-gray-800 bg-opacity-50 rounded-lg p-4">
                                <h4 class="text-white font-medium mb-2">تفاصيل الدفع</h4>
                                <div class="text-gray-300 text-sm space-y-1">
                                    @switch(request('payment_method'))
                                        @case('bank_transfer')
                                            <p><strong>الحساب البنكي:</strong> 1234567890</p>
                                            <p><strong>اسم البنك:</strong> البنك الأهلي المصري</p>
                                            <p><strong>اسم المستفيد:</strong> Zeus Gym</p>
                                            <p class="text-yellow-400">يرجى إرفاق صورة التحويل</p>
                                            @break
                                            
                                        @case('instapay')
                                            <p><strong>رقم انستا باي:</strong> @ZeusGym</p>
                                            <p class="text-yellow-400">يرجى إرفاق صورة المعاملة</p>
                                            @break
                                            
                                        @case('vodafone_cash')
                                            <p><strong>رقم فودافون كاش:</strong> 01012345678</p>
                                            <p class="text-yellow-400">يرجى إرفاق صورة الإيصال</p>
                                            @break
                                    @endswitch
                                </div>
                            </div>
                        @endif

                        <!-- Transaction Reference -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">رقم المعاملة (اختياري)</label>
                            <input type="text" name="transaction_reference" class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="أدخل رقم المعاملة إن وجد">
                        </div>

                        <!-- Upload Payment Proof -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">صورة الدفع</label>
                            <div id="uploadArea" class="upload-area rounded-xl p-8 text-center cursor-pointer">
                                <input type="file" id="paymentProof" name="payment_proof" accept="image/*" class="hidden" required>
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                <p class="text-white font-medium mb-2">اسحب وأفلت الصورة هنا أو انقر للاختيار</p>
                                <p class="text-gray-400 text-sm">PNG, JPG, GIF (حتى 5MB)</p>
                            </div>
                            <div id="previewContainer" class="mt-4 hidden">
                                <img id="imagePreview" class="w-full rounded-lg" alt="Payment proof">
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">ملاحظات (اختياري)</label>
                            <textarea name="notes" rows="3" class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="أي ملاحظات إضافية..."></textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" id="submitBtn" class="btn-primary w-full py-4 rounded-lg text-white font-medium text-lg disabled:opacity-50" disabled>
                            <i class="fas fa-upload ml-2"></i>
                            تحميل صورة الدفع وإكمال التسجيل
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="text-center">
            <div class="w-16 h-16 border-4 border-blue-500 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
            <p class="text-white">جاري تحميل صورة الدفع...</p>
        </div>
    </div>

    <script>
        let selectedPaymentMethod = null;
        let selectedFile = null;

        function selectPaymentMethod(method, element) {
            // Remove selected class from all cards
            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selected class to clicked card
            element.classList.add('selected');
            
            // Set hidden input value
            document.getElementById('selectedPaymentMethod').value = method;
            selectedPaymentMethod = method;
            
            // Show payment details
            document.getElementById('paymentDetails').classList.remove('hidden');
            
            // Update payment details based on method
            updatePaymentDetails(method);
        }

        function updatePaymentDetails(method) {
            // You can update the payment details based on the selected method
            console.log('Payment method selected:', method);
        }

        // File upload handling
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('paymentProof');
        const previewContainer = document.getElementById('previewContainer');
        const imagePreview = document.getElementById('imagePreview');

        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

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
                handleFileSelect(files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            // Validate file type
            if (!file.type.startsWith('image/')) {
                alert('يرجى اختيار ملف صورة');
                return;
            }
            
            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('حجم الملف يجب أن لا يتجاوز 5MB');
                return;
            }
            
            selectedFile = file;
            
            // Show preview
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                uploadArea.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }

        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!selectedPaymentMethod) {
                alert('يرجى اختيار طريقة الدفع');
                return;
            }
            
            if (!selectedFile) {
                alert('يرجى تحميل صورة الدفع');
                return;
            }
            
            const formData = new FormData(this);
            const loadingOverlay = document.getElementById('loadingOverlay');
            const submitBtn = document.getElementById('submitBtn');
            
            loadingOverlay.classList.remove('hidden');
            submitBtn.disabled = true;
            
            fetch(`/subscriber/payment/upload/{{ $payment->id }}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                loadingOverlay.classList.add('hidden');
                submitBtn.disabled = false;
                
                if (data.success) {
                    // Redirect to pending status page
                    window.location.href = data.redirect_url;
                } else {
                    alert('حدث خطأ: ' + data.message);
                }
            })
            .catch(error => {
                loadingOverlay.classList.add('hidden');
                submitBtn.disabled = false;
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

