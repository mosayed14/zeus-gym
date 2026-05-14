<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>في انتظار الموافقة - Zeus Gym</title>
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

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .progress-bar {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 9999px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            height: 100%;
            border-radius: 9999px;
            animation: progress 3s ease-in-out infinite;
        }

        @keyframes progress {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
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
                <p class="text-gray-400">شكراً لتسجيلك معنا</p>
            </div>

            <!-- Progress Steps -->
            <div class="flex justify-center mb-8">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-sm font-medium text-white">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="w-16 h-1 bg-green-500"></div>
                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-sm font-medium text-white">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="w-16 h-1 bg-yellow-500"></div>
                    <div class="w-8 h-8 rounded-full bg-yellow-500 pulse-animation flex items-center justify-center text-sm font-medium text-white">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>

            <!-- Pending Status Card -->
            <div class="glass-morphism rounded-2xl p-8">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-yellow-500 bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hourglass-half text-yellow-400 text-3xl pulse-animation"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-4">طلبك قيد المراجعة</h2>
                    <p class="text-gray-300 text-lg mb-6">تم استلام طلبك بنجاح وجاري مراجعته من قبل الإدارة</p>
                </div>

                <!-- Status Timeline -->
                <div class="space-y-4 mb-8">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <div class="flex-1 mr-4">
                            <p class="text-white font-medium">تم إنشاء الحساب</p>
                            <p class="text-gray-400 text-sm">تم إنشاء حسابك بنجاح</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <div class="flex-1 mr-4">
                            <p class="text-white font-medium">تم تحميل صورة الدفع</p>
                            <p class="text-gray-400 text-sm">تم استلام صورة الدفع بنجاح</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center pulse-animation">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </div>
                        <div class="flex-1 mr-4">
                            <p class="text-yellow-400 font-medium">قيد المراجعة</p>
                            <p class="text-gray-400 text-sm">جاري مراجعة طلبك من قبل الإدارة</p>
                        </div>
                    </div>
                    <div class="flex items-center opacity-50">
                        <div class="w-8 h-8 bg-gray-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <div class="flex-1 mr-4">
                            <p class="text-gray-400 font-medium">الموافقة والتفعيل</p>
                            <p class="text-gray-500 text-sm">سيتم إشعارك عبر البريد الإلكتروني</p>
                        </div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mb-8">
                    <div class="flex justify-between text-sm text-gray-400 mb-2">
                        <span>تقدم المراجعة</span>
                        <span>75%</span>
                    </div>
                    <div class="progress-bar h-3">
                        <div class="progress-fill" style="width: 75%"></div>
                    </div>
                </div>

                <!-- Important Information -->
                <div class="bg-blue-500 bg-opacity-10 border border-blue-500 border-opacity-30 rounded-xl p-6 mb-6">
                    <h3 class="text-lg font-semibold text-white mb-3 flex items-center">
                        <i class="fas fa-info-circle text-blue-400 ml-2"></i>
                        معلومات هامة
                    </h3>
                    <ul class="text-gray-300 space-y-2 text-sm">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-400 ml-2 mt-1"></i>
                            <span>سيتم مراجعة طلبك خلال 24 ساعة من وقت التقديم</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-400 ml-2 mt-1"></i>
                            <span>سيتم إرسال إشعار عبر البريد الإلكتروني عند الموافقة على طلبك</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-400 ml-2 mt-1"></i>
                            <span>بعد الموافقة، يمكنك تسجيل الدخول والبدء في استخدام حسابك</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-400 ml-2 mt-1"></i>
                            <span>في حالة وجود أي مشاكل، سيتم التواصل معك عبر البريد الإلكتروني</span>
                        </li>
                    </ul>
                </div>

                <!-- Check Status Button -->
                <div class="text-center mb-6">
                    <button onclick="checkStatus()" class="btn-primary px-6 py-3 rounded-lg text-white font-medium">
                        <i class="fas fa-sync ml-2"></i>
                        تحديث حالة الطلب
                    </button>
                </div>

                <!-- Contact Information -->
                <div class="text-center">
                    <p class="text-gray-400 text-sm mb-2">للاستفسارات، تواصل معنا عبر:</p>
                    <div class="flex justify-center space-x-4 space-x-reverse">
                        <a href="mailto:info@zeusgym.com" class="text-blue-400 hover:text-blue-300">
                            <i class="fas fa-envelope ml-1"></i>
                            info@zeusgym.com
                        </a>
                        <a href="tel:+201234567890" class="text-blue-400 hover:text-blue-300">
                            <i class="fas fa-phone ml-1"></i>
                            +20 123 456 7890
                        </a>
                    </div>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-6">
                <a href="/" class="text-gray-400 hover:text-white text-sm">
                    <i class="fas fa-arrow-right ml-1"></i>
                    العودة إلى الصفحة الرئيسية
                </a>
            </div>
        </div>
    </div>

    <!-- Status Modal -->
    <div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="glass-morphism rounded-2xl p-8 max-w-md w-full mx-4">
            <div class="text-center">
                <div id="statusIcon" class="w-16 h-16 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-sync text-blue-400 text-2xl animate-spin"></i>
                </div>
                <h3 id="statusTitle" class="text-xl font-semibold text-white mb-2">جاري التحقق...</h3>
                <p id="statusMessage" class="text-gray-300 mb-6">يرجى الانتظار</p>
                <button onclick="closeStatusModal()" class="btn-primary px-6 py-2 rounded-lg text-white">
                    إغلاق
                </button>
            </div>
        </div>
    </div>

    <script>
        function checkStatus() {
            const modal = document.getElementById('statusModal');
            const icon = document.getElementById('statusIcon');
            const title = document.getElementById('statusTitle');
            const message = document.getElementById('statusMessage');
            
            // Show modal with loading state
            modal.classList.remove('hidden');
            icon.innerHTML = '<i class="fas fa-sync text-blue-400 text-2xl animate-spin"></i>';
            title.textContent = 'جاري التحقق...';
            message.textContent = 'يرجى الانتظار';
            
            // Check status (you would need to implement this endpoint)
            fetch('/subscriber/check-status', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    // You would need to pass the email or user ID
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update modal with status
                    if (data.status === 'active') {
                        icon.innerHTML = '<i class="fas fa-check text-green-400 text-2xl"></i>';
                        icon.className = 'w-16 h-16 bg-green-500 bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4';
                        title.textContent = 'تم الموافقة!';
                        message.textContent = 'تم تفعيل حسابك. يمكنك تسجيل الدخول الآن.';
                        
                        // Show login link
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 3000);
                    } else {
                        icon.innerHTML = '<i class="fas fa-clock text-yellow-400 text-2xl"></i>';
                        title.textContent = 'قيد المراجعة';
                        message.textContent = data.message || 'طلبك لا يزال قيد المراجعة.';
                    }
                } else {
                    icon.innerHTML = '<i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i>';
                    title.textContent = 'خطأ';
                    message.textContent = data.message || 'حدث خطأ في التحقق من الحالة.';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                icon.innerHTML = '<i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i>';
                title.textContent = 'خطأ';
                message.textContent = 'حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.';
            });
        }
        
        function closeStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }
        
        // Auto-check status every 5 minutes
        setInterval(() => {
            checkStatus();
        }, 300000);
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

