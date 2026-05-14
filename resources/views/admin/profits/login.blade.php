<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأرباح - Zeus Gym</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
        }
        .glass-card {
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
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="glass-card rounded-xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-chart-line text-white text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold gradient-text">تقارير الأرباح</h2>
            <p class="text-gray-400 mt-2">يرجى إدخال كلمة المرور للوصول</p>
        </div>

        @if(session('error'))
            <div class="bg-red-500 bg-opacity-20 text-red-400 p-4 rounded-lg mb-6">
                <i class="fas fa-exclamation-circle ml-2"></i>{{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.profits.login') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">كلمة المرور</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-700 text-white focus:border-blue-500 focus:outline-none"
                    placeholder="أدخل كلمة المرور">
            </div>
            <button type="submit" class="btn-primary w-full py-3 rounded-lg text-white font-medium">
                <i class="fas fa-lock-open ml-2"></i>دخول
            </button>
        </form>

        <div class="mt-6 text-center">
                    <a href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="text-gray-400 hover:text-blue-400 text-sm ml-4">
                        <i class="fas fa-globe ml-1"></i>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
                    </a>
                    <a href="{{ route('admin.control-panel') }}" class="text-gray-400 hover:text-blue-400 text-sm">
                <i class="fas fa-arrow-right ml-2"></i>العودة للوحة التحكم
            </a>
        </div>
    </div>
</body>
</html>
