<!-- Subscriber Navigation -->
<nav class="glass-morphism-dark border-b border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('subscriber.dashboard') }}" class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Zeus Gym" class="h-8 w-8 mr-3">
                    <span class="text-white font-bold text-xl">Zeus Gym</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('subscriber.dashboard') }}" 
                   class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-300 {{ request()->routeIs('subscriber.dashboard') ? 'bg-gray-900 text-white' : '' }}">
                    <i class="fas fa-home mr-2"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('subscriber.subscription.index') }}" 
                   class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-300 {{ request()->routeIs('subscriber.subscription.*') ? 'bg-gray-900 text-white' : '' }}">
                    <i class="fas fa-crown mr-2"></i>
                    Subscription
                </a>
                
                <a href="{{ route('subscriber.attendance') }}" 
                   class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-300 {{ request()->routeIs('subscriber.attendance') ? 'bg-gray-900 text-white' : '' }}">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Attendance
                </a>
                
                <a href="{{ route('subscriber.payments') }}" 
                   class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-300 {{ request()->routeIs('subscriber.payment.*') ? 'bg-gray-900 text-white' : '' }}">
                    <i class="fas fa-credit-card mr-2"></i>
                    Payments
                </a>
                
                <a href="{{ route('subscriber.id-card') }}" 
                   class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-300 {{ request()->routeIs('subscriber.id-card') ? 'bg-gray-900 text-white' : '' }}">
                    <i class="fas fa-id-card mr-2"></i>
                    ID Card
                </a>
            </div>

            <!-- Profile Dropdown -->
            <div class="relative">
                <button onclick="toggleProfileDropdown()" class="flex items-center text-gray-300 hover:text-white focus:outline-none focus:text-white p-2 rounded-md text-sm">
                    <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : asset('images/default-avatar.png') }}" alt="{{ auth()->user()->display_name }}">
                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                </button>

                <!-- Dropdown Menu -->
                <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-gray-800 ring-1 ring-black ring-opacity-5 z-50">
                    <div class="py-1">
                        <a href="{{ route('subscriber.profile') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                            <i class="fas fa-user mr-2"></i>
                            Profile
                        </a>
                        <a href="{{ route('subscriber.notifications') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                            <i class="fas fa-bell mr-2"></i>
                            Notifications
                            @if(auth()->user()->unreadNotifications()->count() > 0)
                                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-2">
                                    {{ auth()->user()->unreadNotifications()->count() }}
                                </span>
                            @endif
                        </a>
                        <div class="border-t border-gray-700"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu button -->
    <div class="md:hidden">
        <div class="flex items-center justify-between px-4 py-3">
            <div class="flex items-center">
                <a href="{{ route('subscriber.dashboard') }}" class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Zeus Gym" class="h-8 w-8 mr-3">
                    <span class="text-white font-bold text-xl">Zeus Gym</span>
                </a>
            </div>
            <button onclick="toggleMobileMenu()" class="text-gray-300 hover:text-white p-2 rounded-md">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden glass-morphism-dark border-b border-gray-700">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('subscriber.dashboard') }}" class="block px-3 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                <i class="fas fa-home mr-2"></i>
                Dashboard
            </a>
            <a href="{{ route('subscriber.subscription.index') }}" class="block px-3 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                <i class="fas fa-crown mr-2"></i>
                Subscription
            </a>
            <a href="{{ route('subscriber.attendance') }}" class="block px-3 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                <i class="fas fa-calendar-check mr-2"></i>
                Attendance
            </a>
            <a href="{{ route('subscriber.payments') }}" class="block px-3 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                <i class="fas fa-credit-card mr-2"></i>
                Payments
            </a>
            <a href="{{ route('subscriber.id-card') }}" class="block px-3 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                <i class="fas fa-id-card mr-2"></i>
                ID Card
            </a>
        </div>
    </div>

    <script>
        // Profile dropdown functionality
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Mobile menu functionality
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.getElementById('profileDropdown');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (!event.target.closest('#profileDropdown') && !profileDropdown.classList.contains('hidden')) {
                profileDropdown.classList.add('hidden');
            }
            
            if (!event.target.closest('#mobileMenu') && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Close mobile menu when window is resized to desktop size
        window.addEventListener('resize', function() {
            const mobileMenu = document.getElementById('mobileMenu');
            if (window.innerWidth >= 768 && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>
</nav>
