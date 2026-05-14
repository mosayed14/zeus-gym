<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل المشترك - Zeus Gym</title>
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

        .plan-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            border-color: rgba(59, 130, 246, 0.3);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
        }

        .plan-card.selected {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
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

        .step-indicator {
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            background: #3b82f6;
            color: white;
        }

        .step-indicator.completed {
            background: #22c55e;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-4xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-dumbbell text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold gradient-text mb-2">Zeus Gym</h1>
                <p class="text-gray-400">انضم إلى مجتمعنا وابدأ رحلتك نحو اللياقة</p>
            </div>

            <!-- Progress Steps -->
            <div class="flex justify-center mb-8">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <div class="step-indicator active w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium">
                        1
                    </div>
                    <div class="w-16 h-1 bg-gray-600"></div>
                    <div class="step-indicator w-8 h-8 rounded-full bg-gray-600 flex items-center justify-center text-sm font-medium">
                        2
                    </div>
                    <div class="w-16 h-1 bg-gray-600"></div>
                    <div class="step-indicator w-8 h-8 rounded-full bg-gray-600 flex items-center justify-center text-sm font-medium">
                        3
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="glass-morphism rounded-2xl p-8">
                <form id="registrationForm" class="space-y-6">
                    @csrf
                    
                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-xl font-semibold text-white mb-4">المعلومات الشخصية</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">الاسم الكامل</label>
                                <input type="text" name="name" required class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="أدخل اسمك الكامل">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">البريد الإلكتروني</label>
                                <input type="email" name="email" required class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="example@email.com">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">كلمة المرور</label>
                                <input type="password" name="password" required minlength="8" class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="********">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" required class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="********">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">رقم الهاتف</label>
                                <input type="tel" name="phone" required class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="01xxxxxxxxx">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">تاريخ الميلاد</label>
                                <input type="date" name="birth_date" required class="input-glass w-full px-4 py-3 rounded-lg text-white">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">الجنس</label>
                                <select name="gender" required class="input-glass w-full px-4 py-3 rounded-lg text-white">
                                    <option value="">اختر</option>
                                    <option value="male">ذكر</option>
                                    <option value="female">أنثى</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-medium mb-2">العنوان</label>
                                <textarea name="address" required rows="2" class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400" placeholder="أدخل عنوانك الكامل"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Subscription Plans -->
                    <div>
                        <h3 class="text-xl font-semibold text-white mb-4">اختر خطة الاشتراك</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($plans as $plan)
                                <div class="plan-card rounded-xl p-6" onclick="selectPlan({{ $plan->id }}, this)">
                                    <div class="text-center">
                                        <h4 class="text-lg font-semibold text-white mb-2">{{ $plan->name }}</h4>
                                        <div class="text-2xl font-bold text-blue-400 mb-2">{{ number_format($plan->price) }} ج.م</div>
                                        <p class="text-gray-400 text-sm mb-4">{{ $plan->description }}</p>
                                        <ul class="text-gray-300 text-sm space-y-2">
                                            @if($plan->sessions_allowed)
                                                <li><i class="fas fa-check text-green-400 ml-2"></i>{{ $plan->sessions_allowed }} جلسة</li>
                                            @endif
                                            @if($plan->duration_days)
                                                <li><i class="fas fa-calendar text-green-400 ml-2"></i>{{ $plan->duration_days }} يوم</li>
                                            @endif
                                            @if($plan->is_popular)
                                                <li><i class="fas fa-star text-yellow-400 ml-2"></i>الأكثر شعبية</li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <input type="hidden" name="subscription_plan_id" id="selectedPlan" required>
                    </div>

                    <!-- Terms and Conditions -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" required class="ml-2">
                            <span class="text-gray-300 text-sm">أوافق على <a href="#" class="text-blue-400 hover:underline">الشروط والأحكام</a> و <a href="#" class="text-blue-400 hover:underline">سياسة الخصوصية</a></span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" class="btn-primary w-full py-4 rounded-lg text-white font-medium text-lg">
                            <i class="fas fa-user-plus ml-2"></i>
                            إنشاء الحساب والمتابعة للدفع
                        </button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="text-center mt-6">
                    <p class="text-gray-400 text-sm">
                        لديك حساب بالفعل؟
                        <a href="{{ route('login') }}" class="text-blue-400 hover:underline">تسجيل الدخول</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="text-center">
            <div class="w-16 h-16 border-4 border-blue-500 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
            <p class="text-white">جاري إنشاء الحساب...</p>
        </div>
    </div>

    <script>
        let selectedPlanId = null;

        function selectPlan(planId, element) {
            // Remove selected class from all plans
            document.querySelectorAll('.plan-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selected class to clicked plan
            element.classList.add('selected');
            
            // Set hidden input value
            document.getElementById('selectedPlan').value = planId;
            selectedPlanId = planId;
        }

        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!selectedPlanId) {
                alert('يرجى اختيار خطة اشتراك');
                return;
            }
            
            const formData = new FormData(this);
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            loadingOverlay.classList.remove('hidden');
            
            fetch('/subscriber/register', {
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
                
                if (data.success) {
                    // Redirect to payment upload page
                    window.location.href = data.redirect_url;
                } else {
                    alert('حدث خطأ: ' + data.message);
                }
            })
            .catch(error => {
                loadingOverlay.classList.add('hidden');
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

