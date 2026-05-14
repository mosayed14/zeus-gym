<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Zeus Gym') - Zeus Gym</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');
        
        * { box-sizing: border-box; }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0f0f23 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-morphism-dark {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }

        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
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

        .btn-secondary {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
            transform: translateY(-2px);
        }

        /* Responsive table scroll */
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        /* Responsive fixes */
        @media (max-width: 640px) {
            .container { padding-left: 0.75rem; padding-right: 0.75rem; }
            h1.text-3xl { font-size: 1.5rem !important; }
            h2.text-2xl { font-size: 1.25rem !important; }
            .text-2xl { font-size: 1.125rem !important; }
            .text-xl { font-size: 1rem !important; }
            .text-lg { font-size: 0.938rem !important; }
            .p-6 { padding: 0.75rem !important; }
            .p-4 { padding: 0.5rem !important; }
            .gap-6 { gap: 0.75rem !important; }
            .gap-4 { gap: 0.5rem !important; }
            .rounded-xl { border-radius: 0.75rem !important; }
            .grid-cols-3, .lg\\:grid-cols-3, .lg\\:grid-cols-2 { grid-template-columns: 1fr !important; }
            .md\\:grid-cols-2 { grid-template-columns: 1fr !important; }
            .md\\:grid-cols-4 { grid-template-columns: repeat(2, 1fr) !important; }
        }
        @media (min-width: 641px) and (max-width: 1024px) {
            .container { padding-left: 1rem; padding-right: 1rem; }
            .lg\\:grid-cols-3 { grid-template-columns: repeat(2, 1fr) !important; }
            .md\\:grid-cols-4 { grid-template-columns: repeat(2, 1fr) !important; }
        }
    </style>
    @yield('styles')
</head>
<body class="text-white">
    <!-- Navigation -->
    <nav class="glass-morphism-dark px-3 py-3 sm:px-4 sm:py-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <i class="fas fa-dumbbell text-blue-500 text-xl sm:text-2xl"></i>
                <h1 class="text-lg sm:text-2xl font-bold gradient-text">Zeus Gym</h1>
            </div>
            
            <!-- Mobile hamburger -->
            <button id="navToggle" class="sm:hidden text-gray-300 hover:text-white text-xl" onclick="toggleNav()">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Desktop nav -->
            <div id="navMenu" class="hidden sm:flex gap-2 sm:gap-4 items-center">
                <!-- Language Switcher -->
                <a href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="text-gray-300 hover:text-blue-400 transition-colors text-sm" title="{{ __('Language') }}">
                    <i class="fas fa-globe ml-1"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}</span>
                </a>

                <a href="{{ route('account.dashboard') }}" class="text-gray-300 hover:text-blue-400 transition-colors text-sm sm:text-base">
                    <i class="fas fa-home ml-1 sm:ml-2"></i><span class="hidden xs:inline">{{ __('Home') }}</span>
                </a>
                
                @auth
                    @if(auth()->user()->isAdmin())
                        @include('components.notification-bell')
                    @endif
                @endauth
                
                @yield('nav-buttons')
            </div>
        </div>
        <!-- Mobile dropdown -->
        <div id="navDropdown" class="hidden sm:hidden mt-3 space-y-2 px-2">
            <a href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="block text-gray-300 hover:text-blue-400 py-2 text-sm"><i class="fas fa-globe ml-2"></i>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
            <a href="{{ route('account.dashboard') }}" class="block text-gray-300 hover:text-blue-400 py-2 text-sm"><i class="fas fa-home ml-2"></i>{{ __('Home') }}</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="py-2">@include('components.notification-bell')</div>
                @endif
            @endauth
            @yield('nav-buttons')
        </div>
    </nav>

    <script>
        function toggleNav() {
            const dd = document.getElementById('navDropdown');
            const icon = document.querySelector('#navToggle i');
            dd.classList.toggle('hidden');
            if (dd.classList.contains('hidden')) {
                icon.className = 'fas fa-bars';
            } else {
                icon.className = 'fas fa-times';
            }
        }
    </script>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    @yield('scripts')

    @auth
        @include('components.support-chat')
    @endauth

    @include('components.copyright-footer')
</body>
</html>
