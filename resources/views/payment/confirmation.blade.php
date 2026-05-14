<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد الدفع - Zeus Gym</title>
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
        
        .success-animation {
            animation: successPulse 2s ease-in-out infinite;
        }
        
        @keyframes successPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        
        .checkmark-circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #10b981;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        
        .checkmark {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #10b981;
            stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px #10b981;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }
        
        .checkmark-check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }
        
        @keyframes stroke {
            100% { stroke-dashoffset: 0; }
        }
        
        @keyframes scale {
            0%, 100% { transform: none; }
            50% { transform: scale3d(1.1, 1.1, 1); }
        }
        
        @keyframes fill {
            100% { box-shadow: inset 0px 0px 0px 30px #10b981; }
        }
        
        .floating-shape {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    </style>
</head>
<body>
    <!-- Floating Shapes -->
    <div class="floating-shape" style="top: 10%; left: 10%; width: 100px; height: 100px; background: linear-gradient(135deg, #3b82f6, #1e40af); border-radius: 50%;"></div>
    <div class="floating-shape" style="top: 70%; right: 15%; width: 150px; height: 150px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; animation-delay: 2s;"></div>
    <div class="floating-shape" style="bottom: 20%; left: 20%; width: 80px; height: 80px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 50%; animation-delay: 4s;"></div>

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
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="glass-morphism-dark rounded-2xl p-8 w-full max-w-md text-center">
            <!-- Success Icon -->
            <div class="mb-6">
                <svg class="checkmark mx-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>

            <!-- Success Message -->
            <h2 class="text-3xl font-bold gradient-text mb-4">تم إرسال طلب الدفع بنجاح!</h2>
            
            <!-- Details -->
            <div class="space-y-4 mb-8">
                <div class="glass-morphism-dark rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-white mb-2">تفاصيل الطلب</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-400">المبلغ:</span>
                            <span class="text-white font-medium">{{ request('amount', '150') }} ج.م</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">طريقة الدفع:</span>
                            <span class="text-white font-medium">
                                @switch(request('payment_method'))
                                    @case('bank_transfer')
                                        تحويل بنكي
                                        @break
                                    @case('instapay')
                                        انستا باي
                                        @break
                                    @case('vodafone_cash')
                                        فودافون كاش
                                        @break
                                    @default
                                        غير محدد
                                @endswitch
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">الحالة:</span>
                            <span class="text-yellow-400 font-medium">في انتظار الموافقة</span>
                        </div>
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="bg-yellow-500 bg-opacity-10 border border-yellow-500 border-opacity-30 rounded-lg p-4">
                    <div class="flex items-center text-yellow-400 mb-2">
                        <i class="fas fa-info-circle ml-2"></i>
                        <span class="font-medium">مهم</span>
                    </div>
                    <p class="text-gray-300 text-sm">
                        تم إرسال طلب الدفع إلى الإدارة. سيتم مراجعته من قبل المسؤولين (الإدارة، السوبر أدمن، الريسبشن) وسيتم إعلامك بالنتيجة خلال 24 ساعة.
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ url('/account') }}" class="block w-full btn-primary py-3 px-4 rounded-lg text-white font-medium">
                    <i class="fas fa-home ml-2"></i>العودة للحساب
                </a>
                <a href="{{ url('/account') }}#payments" class="block w-full glass-morphism-dark py-3 px-4 rounded-lg text-white font-medium hover:bg-gray-700 transition-colors">
                    <i class="fas fa-credit-card ml-2"></i>عرض المدفوعات
                </a>
            </div>

            <!-- Additional Info -->
            <div class="mt-6 text-center">
                <p class="text-gray-400 text-sm">
                    لأي استفسار، يرجى التواصل مع الإدارة
                </p>
                <div class="flex justify-center space-x-4 space-x-reverse mt-2">
                    <a href="tel:+20123456789" class="text-blue-400 hover:text-blue-300 text-sm">
                        <i class="fas fa-phone ml-1"></i>+20123456789
                    </a>
                    <a href="mailto:info@zeusgym.com" class="text-blue-400 hover:text-blue-300 text-sm">
                        <i class="fas fa-envelope ml-1"></i>info@zeusgym.com
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-redirect after 10 seconds (optional)
        setTimeout(() => {
            // Uncomment below line if you want auto-redirect
            // window.location.href = '{{ url("/account") }}';
        }, 10000);

        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            const successIcon = document.querySelector('.checkmark');
            successIcon.classList.add('success-animation');
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

