<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التسجيل - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-morphism {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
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
            background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            border: 1px solid rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.5);
        }

        .btn-primary:active {
            transform: translateY(-1px) scale(1.01);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .input-glass:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: translateY(-1px);
        }

        .input-glass:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(59, 130, 246, 0.3);
        }

        .floating-shape {
            position: absolute;
            opacity: 0.15;
            animation: float 8s ease-in-out infinite;
            filter: blur(1px);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-15px) rotate(90deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
            75% { transform: translateY(-15px) rotate(270deg); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.15; }
            50% { transform: scale(1.1); opacity: 0.25; }
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes slideInUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .shape-1 {
            top: 10%;
            left: 10%;
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border-radius: 50%;
            animation-delay: 0s, 1s;
            animation: float 8s ease-in-out infinite, pulse 4s ease-in-out infinite;
        }

        .shape-2 {
            top: 60%;
            right: 10%;
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation-delay: 2s, 3s;
            animation: float 8s ease-in-out infinite, pulse 4s ease-in-out infinite;
        }

        .shape-3 {
            bottom: 15%;
            left: 25%;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-radius: 50%;
            animation-delay: 4s, 5s;
            animation: float 8s ease-in-out infinite, pulse 4s ease-in-out infinite;
        }

        .shape-4 {
            top: 25%;
            right: 25%;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #60a5fa, #93c5fd);
            border-radius: 20% 80% 80% 20% / 80% 20% 20% 80%;
            animation-delay: 1s, 2s;
            animation: float 6s ease-in-out infinite, pulse 3s ease-in-out infinite;
        }

        .shape-5 {
            bottom: 30%;
            right: 40%;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-radius: 50%;
            animation-delay: 3s, 4s;
            animation: float 7s ease-in-out infinite, pulse 3.5s ease-in-out infinite;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .success-message {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #3b82f6;
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
        }

        .loading-spinner {
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-top: 2px solid #3b82f6;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .step-indicator {
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
        }

        .step-indicator.completed {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .form-section {
            opacity: 0;
            transform: translateY(20px);
            animation: slideInUp 0.6s ease-out forwards;
        }

        .form-section:nth-child(1) { animation-delay: 0.2s; }
        .form-section:nth-child(2) { animation-delay: 0.4s; }
        .form-section:nth-child(3) { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <!-- Floating Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    <div class="floating-shape shape-4"></div>
    <div class="floating-shape shape-5"></div>

    <!-- Navigation -->
    <nav class="glass-morphism-dark p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 space-x-reverse">
                <i class="fas fa-dumbbell text-blue-500 text-2xl"></i>
                <h1 class="text-2xl font-bold gradient-text">Zeus Gym</h1>
            </div>
            <div class="flex space-x-6 space-x-reverse">
                <a href="{{ url('/') }}" class="nav-link hover:text-blue-400 transition-colors">
                    <i class="fas fa-home ml-2"></i>الرئيسية
                </a>
                <a href="{{ url('/login') }}" class="nav-link hover:text-blue-400 transition-colors">
                    <i class="fas fa-sign-in-alt ml-2"></i>تسجيل الدخول
                </a>
            </div>
        </div>
    </nav>

    <!-- Registration Form -->
    <div class="min-h-screen flex items-center justify-center p-4" style="animation: fadeInUp 0.8s ease-out;">
        <div class="glass-morphism-dark rounded-2xl p-8 w-full max-w-2xl" style="animation: slideInRight 0.6s ease-out;">
            <!-- Logo and Title -->
            <div class="text-center mb-8" style="animation: fadeInUp 0.8s ease-out 0.2s both;">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 mb-4" style="animation: pulse 2s ease-in-out infinite;">
                    <i class="fas fa-dumbbell text-white text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold gradient-text mb-2">إنشاء حساب جديد</h2>
                <p class="text-gray-400">انضم إلى عائلة Zeus Gym وابدأ رحلتك للياقة البدنية</p>
            </div>

            <!-- Progress Steps -->
            <div class="flex justify-center mb-8">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <div class="step-indicator active w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium">1</div>
                    <div class="w-16 h-1 bg-gray-600"></div>
                    <div class="step-indicator w-8 h-8 rounded-full bg-gray-600 flex items-center justify-center text-sm font-medium">2</div>
                </div>
            </div>

            <!-- Messages -->
            @if ($errors->any())
                <div class="error-message rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle ml-2"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p class="text-sm">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="success-message rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle ml-2"></i>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Registration Form -->
            <form action="{{ route('register.submit') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Personal Information -->
                <div class="space-y-4 form-section">
                    <h3 class="text-lg font-medium text-gray-300 flex items-center">
                        <i class="fas fa-user ml-2 text-blue-400"></i>
                        المعلومات الشخصية
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Name -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-user ml-2"></i>الاسم الكامل
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name') }}"
                                required
                                class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                placeholder="أدخل اسمك الكامل"
                            >
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-envelope ml-2"></i>البريد الإلكتروني
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                required
                                class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                placeholder="example@email.com"
                            >
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-phone ml-2"></i>رقم الهاتف
                            </label>
                            <input 
                                type="tel" 
                                name="phone" 
                                value="{{ old('phone') }}"
                                required
                                class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                placeholder="+201234567890"
                            >
                        </div>

                        <!-- Birth Date -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-calendar ml-2"></i>تاريخ الميلاد
                            </label>
                            <input 
                                type="date" 
                                name="birth_date" 
                                value="{{ old('birth_date') }}"
                                class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                            >
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-venus-mars ml-2"></i>الجنس
                            </label>
                            <select 
                                name="gender" 
                                class="input-glass w-full px-4 py-3 rounded-lg text-white focus:outline-none"
                            >
                                <option value="">اختر الجنس</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>أخرى</option>
                            </select>
                        </div>

                        <!-- Address -->
                        <div class="md:col-span-2">
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-map-marker-alt ml-2"></i>العنوان
                            </label>
                            <input 
                                type="text" 
                                name="address" 
                                value="{{ old('address') }}"
                                class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                placeholder="أدخل عنوانك الكامل"
                            >
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="space-y-4 pt-6 border-t border-gray-700 form-section">
                    <h3 class="text-lg font-medium text-gray-300 flex items-center">
                        <i class="fas fa-lock ml-2 text-blue-400"></i>
                        معلومات الحساب
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Password -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-lock ml-2"></i>كلمة المرور
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password"
                                    required
                                    class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                    placeholder="••••••••"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword('password')"
                                    class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-400 transition-colors"
                                >
                                    <i class="fas fa-eye" id="password-toggle"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">
                                <i class="fas fa-lock ml-2"></i>تأكيد كلمة المرور
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    name="password_confirmation" 
                                    id="password_confirmation"
                                    required
                                    class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                                    placeholder="••••••••"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-400 transition-colors"
                                >
                                    <i class="fas fa-eye" id="password_confirmation-toggle"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Password Strength Indicator -->
                    <div class="mt-2">
                        <div class="flex items-center justify-between text-xs text-gray-400 mb-1">
                            <span>قوة كلمة المرور</span>
                            <span id="strength-text">ضعيفة</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div id="strength-bar" class="h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="flex items-start form-section">
                    <input type="checkbox" name="terms" id="terms" class="mt-1 ml-2 rounded" required>
                    <label for="terms" class="text-gray-300 text-sm">
                        أوافق على <a href="#" class="text-blue-400 hover:text-blue-300">الشروط والأحكام</a> و <a href="#" class="text-blue-400 hover:text-blue-300">سياسة الخصوصية</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    id="register-btn"
                    class="btn-primary w-full py-3 px-4 rounded-lg text-white font-medium flex items-center justify-center"
                >
                    <span id="register-text">إنشاء الحساب</span>
                    <div class="loading-spinner ml-2 hidden" id="register-spinner"></div>
                </button>
            </form>

            <!-- Login Link -->
            <div class="text-center mt-8 pt-6 border-t border-gray-700">
                <p class="text-gray-400">
                    لديك حساب بالفعل؟ 
                    <a href="{{ url('/login') }}" class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
                        سجل دخولك
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleIcon = document.getElementById(fieldId + '-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Password strength checker
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');
            
            let strength = 0;
            
            // Check password strength
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            // Update UI
            const percentage = (strength / 5) * 100;
            strengthBar.style.width = percentage + '%';
            
            if (strength <= 2) {
                strengthBar.className = 'h-2 rounded-full transition-all duration-300 bg-red-500';
                strengthText.textContent = 'ضعيفة';
                strengthText.className = 'text-red-400';
            } else if (strength <= 3) {
                strengthBar.className = 'h-2 rounded-full transition-all duration-300 bg-yellow-500';
                strengthText.textContent = 'متوسطة';
                strengthText.className = 'text-yellow-400';
            } else {
                strengthBar.className = 'h-2 rounded-full transition-all duration-300 bg-green-500';
                strengthText.textContent = 'قوية';
                strengthText.className = 'text-green-400';
            }
        });

        // Show loading state
        document.querySelector('form').addEventListener('submit', function() {
            const registerBtn = document.getElementById('register-btn');
            const registerText = document.getElementById('register-text');
            const registerSpinner = document.getElementById('register-spinner');
            
            registerBtn.disabled = true;
            registerText.textContent = 'جاري إنشاء الحساب...';
            registerSpinner.classList.remove('hidden');
        });

        // Add floating animation to shapes with more dynamic movement
        document.addEventListener('DOMContentLoaded', function() {
            const shapes = document.querySelectorAll('.floating-shape');
            shapes.forEach((shape, index) => {
                shape.style.animationDelay = `${index * 0.5}s`;
                
                // Add mouse interaction
                document.addEventListener('mousemove', (e) => {
                    const x = e.clientX / window.innerWidth;
                    const y = e.clientY / window.innerHeight;
                    
                    const moveX = (x - 0.5) * 20;
                    const moveY = (y - 0.5) * 20;
                    
                    shape.style.transform = `translate(${moveX}px, ${moveY}px)`;
                });
            });

            // Add scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = entry.target.dataset.animation || 'fadeInUp 0.6s ease-out';
                    }
                });
            }, observerOptions);

            // Observe form sections
            document.querySelectorAll('.form-section').forEach(el => {
                el.dataset.animation = 'slideInUp 0.6s ease-out';
                observer.observe(el);
            });

            // Dynamic step indicator animation
            const inputs = document.querySelectorAll('input[required]');
            const stepIndicators = document.querySelectorAll('.step-indicator');
            
            function updateProgress() {
                const filledInputs = Array.from(inputs).filter(input => input.value.trim() !== '');
                const progress = (filledInputs.length / inputs.length) * 100;
                
                if (progress > 50) {
                    stepIndicators[0].classList.add('completed');
                    stepIndicators[1].classList.add('active');
                } else {
                    stepIndicators[0].classList.remove('completed');
                    stepIndicators[1].classList.remove('active');
                }
            }
            
            inputs.forEach(input => {
                input.addEventListener('input', updateProgress);
                input.addEventListener('change', updateProgress);
            });
        });
    </script>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

