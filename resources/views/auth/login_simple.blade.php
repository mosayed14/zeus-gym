<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - Zeus Gym</title>
    @include('components.responsive-styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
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
        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .input-glass:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3b82f6;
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
                <a href="{{ url('/') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-home ml-2"></i>الرئيسية
                </a>
                <a href="{{ url('/register') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                    <i class="fas fa-user-plus ml-2"></i>تسجيل جديد
                </a>
            </div>
        </div>
    </nav>

    <!-- Login Form -->
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="glass-morphism-dark rounded-2xl p-8 w-full max-w-md">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 mb-4">
                    <i class="fas fa-dumbbell text-white text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold gradient-text mb-2">مرحباً بعودتك</h2>
                <p class="text-gray-400">سجل دخولك لحسابك في Zeus Gym</p>
            </div>

            <!-- Messages -->
            @if ($errors->any())
                <div class="bg-red-500 bg-opacity-20 border border-red-500 border-opacity-30 text-red-400 rounded-lg p-4 mb-6">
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
                <div class="bg-green-500 bg-opacity-20 border border-green-500 border-opacity-30 text-green-400 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle ml-2"></i>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Email/Username -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">
                        <i class="fas fa-user ml-2"></i>البريد الإلكتروني أو اسم المستخدم
                    </label>
                    <input 
                        type="text" 
                        name="email" 
                        value="{{ old('email') }}"
                        required
                        class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                        placeholder="البريد الإلكتروني أو اسم المستخدم"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">
                        <i class="fas fa-lock ml-2"></i>كلمة المرور
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        required
                        class="input-glass w-full px-4 py-3 rounded-lg text-white placeholder-gray-400 focus:outline-none"
                        placeholder="••••••••"
                    >
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center text-gray-300">
                        <input type="checkbox" name="remember" class="ml-2 rounded">
                        <span class="text-sm">تذكرني</span>
                    </label>
                    <a href="#" class="text-sm text-blue-400 hover:text-blue-300 transition-colors">
                        نسيت كلمة المرور؟
                    </a>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="btn-primary w-full py-3 px-4 rounded-lg text-white font-medium"
                >
                    تسجيل الدخول
                </button>
            </form>

            <!-- Register Link -->
            <div class="text-center mt-8 pt-6 border-t border-gray-700">
                <p class="text-gray-400">
                    ليس لديك حساب؟ 
                    <a href="{{ url('/register') }}" class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
                        سجل الآن
                    </a>
                </p>
            </div>

        </div>
    </div>

    
    @auth
        @include('components.support-chat')
    @endauth
    @include('components.copyright-footer')
</body>
</html>

