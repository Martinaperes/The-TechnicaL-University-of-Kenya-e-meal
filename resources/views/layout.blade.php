<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technical University of Kenya - E-Meal System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#3C5200',
                            light: '#5A7D1A',
                            dark: '#283C00'
                        },
                        accent: '#FFD700',
                        lightBg: '#F8F9F5'
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .hero-pattern {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .meal-card {
            transition: all 0.3s ease;
        }
        
        .meal-card:hover {
            transform: translateY(-5px);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background-color: #FFD700;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }

        /* Mobile menu styles */
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .mobile-menu.open {
            transform: translateX(0);
        }
        
        .overlay {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease-in-out;
        }
        
        .overlay.open {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>
<body class="bg-lightBg text-gray-800">
    <!-- Header Section -->
    <header class="bg-gradient-to-r from-primary-dark via-primary to-primary-light text-white sticky top-0 z-50 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img class="h-10 w-10 md:h-14 md:w-auto" src="https://media.tukenya.ac.ke/general/logo.png" alt="logo">
                    <div class="hidden sm:block text-sm md:text-base font-bold">
                        Technical University of Kenya <span class="text-accent">e-meal</span>
                    </div>
                    <div class="sm:hidden text-sm font-bold">
                        TUK <span class="text-accent">e-meal</span>
                    </div>
                </div>

                <!-- Desktop Navigation - Hidden on mobile -->
                <nav class="hidden lg:block">
                    <ul class="flex space-x-1 xl:space-x-3 items-center">
                        <li>
                            <a href="{{ url('/') }}"
                               class="nav-link relative py-2 px-3 flex items-center rounded transition 
                               {{ request()->routeIs('home') ? 'bg-white/20 text-accent font-bold' : 'hover:bg-white/10' }}">
                                <i class="fas fa-home mr-2"></i> Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/menu') }}"
                               class="nav-link relative py-2 px-3 flex items-center rounded transition 
                               {{ request()->routeIs('menu') ? 'bg-white/20 text-accent font-bold' : 'hover:bg-white/10' }}">
                                <i class="fas fa-utensils mr-2"></i> Menu
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/about') }}"
                               class="nav-link relative py-2 px-3 flex items-center rounded transition 
                               {{ request()->routeIs('about') ? 'bg-white/20 text-accent font-bold' : 'hover:bg-white/10' }}">
                                <i class="fas fa-info-circle mr-2"></i> About
                            </a>
                        </li>

                        @php
                            $cartCount = session()->has('cart') ? count(session('cart')) : 0;
                        @endphp
                        <li>
                            <a href="{{ url('/cart') }}"
                               class="nav-link relative py-2 px-3 flex items-center rounded transition 
                               {{ request()->routeIs('cart') ? 'bg-white/20 text-accent font-bold' : 'hover:bg-white/10' }}">
                                <i class="fas fa-shopping-cart mr-2"></i> Cart
                                <span class="absolute -top-2 -right-2 bg-accent text-primary-dark text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                                    {{ $cartCount }}
                                </span>
                            </a>
                        </li>

                        @guest
                            <li>
                                <a href="{{ route('login') }}"
                                   class="nav-link relative py-2 px-3 flex items-center rounded transition 
                                   {{ request()->routeIs('login') ? 'bg-white/20 text-accent font-bold' : 'hover:bg-white/10' }}">
                                    <i class="fas fa-sign-in-alt mr-2"></i> Login
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('register') }}"
                                   class="nav-link relative py-2 px-3 flex items-center rounded transition 
                                   {{ request()->routeIs('register') ? 'bg-white/20 text-accent font-bold' : 'hover:bg-white/10' }}">
                                    <i class="fas fa-user-plus mr-2"></i> Register
                                </a>
                            </li>
                        @endguest

                        @auth
                            <li class="relative">
                                @php
                                    $names = explode(' ', auth()->user()->name);
                                    $initials = strtoupper(substr($names[0],0,1) . (isset($names[1]) ? substr($names[1],0,1) : ''));
                                @endphp
                                <button id="userMenuButton" class="bg-accent text-white w-10 h-10 rounded-full flex items-center justify-center font-bold focus:outline-none">
                                    {{ $initials }}
                                </button>
                                <div id="userDropdown" class="absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-lg hidden z-50">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endauth
                    </ul>
                </nav>

                <!-- Mobile Navigation Buttons -->
                <div class="flex items-center space-x-4 lg:hidden">
                    <!-- Cart Icon for mobile -->
                    <a href="{{ url('/cart') }}" class="relative text-white">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-accent text-primary-dark text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Avatar for mobile when logged in -->
                    @auth
                        <div class="relative">
                            @php
                                $names = explode(' ', auth()->user()->name);
                                $initials = strtoupper(substr($names[0],0,1) . (isset($names[1]) ? substr($names[1],0,1) : ''));
                            @endphp
                            <span class="bg-accent text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm">
                                {{ $initials }}
                            </span>
                        </div>
                    @endauth

                    <!-- Hamburger Menu Button -->
                    <button id="hamburgerButton" class="text-white focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobileOverlay" class="overlay fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="mobile-menu fixed top-0 left-0 h-full w-80 max-w-full bg-white text-gray-800 z-50 lg:hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <img class="h-10 w-10" src="https://media.tukenya.ac.ke/general/logo.png" alt="logo">
                        <div class="font-bold text-primary">
                            TUK <span class="text-accent">e-meal</span>
                        </div>
                    </div>
                    <button id="closeMenuButton" class="text-gray-600 hover:text-primary">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                @auth
                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            @php
                                $names = explode(' ', auth()->user()->name);
                                $initials = strtoupper(substr($names[0],0,1) . (isset($names[1]) ? substr($names[1],0,1) : ''));
                            @endphp
                            <span class="bg-accent text-primary-dark w-10 h-10 rounded-full flex items-center justify-center font-bold">
                                {{ $initials }}
                            </span>
                            <div>
                                <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-600">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>

            <nav class="p-6">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ url('/') }}"
                           class="flex items-center py-3 px-4 rounded-lg transition {{ request()->routeIs('home') ? 'bg-primary text-white' : 'hover:bg-gray-100' }}">
                            <i class="fas fa-home mr-3 w-5 text-center"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/menu') }}"
                           class="flex items-center py-3 px-4 rounded-lg transition {{ request()->routeIs('menu') ? 'bg-primary text-white' : 'hover:bg-gray-100' }}">
                            <i class="fas fa-utensils mr-3 w-5 text-center"></i>
                            <span>Menu</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/about') }}"
                           class="flex items-center py-3 px-4 rounded-lg transition {{ request()->routeIs('about') ? 'bg-primary text-white' : 'hover:bg-gray-100' }}">
                            <i class="fas fa-info-circle mr-3 w-5 text-center"></i>
                            <span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/cart') }}"
                           class="flex items-center py-3 px-4 rounded-lg transition {{ request()->routeIs('cart') ? 'bg-primary text-white' : 'hover:bg-gray-100' }}">
                            <i class="fas fa-shopping-cart mr-3 w-5 text-center"></i>
                            <span>Cart</span>
                            <span class="ml-auto bg-accent text-primary-dark text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        </a>
                    </li>

                    @guest
                        <li class="border-t border-gray-200 mt-4 pt-4">
                            <a href="{{ route('login') }}"
                               class="flex items-center py-3 px-4 rounded-lg transition {{ request()->routeIs('login') ? 'bg-primary text-white' : 'hover:bg-gray-100' }}">
                                <i class="fas fa-sign-in-alt mr-3 w-5 text-center"></i>
                                <span>Login</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}"
                               class="flex items-center py-3 px-4 rounded-lg transition {{ request()->routeIs('register') ? 'bg-primary text-white' : 'hover:bg-gray-100' }}">
                                <i class="fas fa-user-plus mr-3 w-5 text-center"></i>
                                <span>Register</span>
                            </a>
                        </li>
                    @else
                        <li class="border-t border-gray-200 mt-4 pt-4">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center py-3 px-4 rounded-lg transition hover:bg-gray-100 text-left">
                                    <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer Section -->
    <footer class="bg-gradient-to-r from-primary-dark to-primary text-white pt-12 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-bold mb-4 relative pb-2 after:absolute after:left-0 after:bottom-0 after:w-10 after:h-1 after:bg-accent">Contact Us</h3>
                    <div class="space-y-3">
                        <p class="flex items-center">
                            <i class="fas fa-map-marker-alt text-accent mr-3 w-5"></i> 
                            <span class="text-sm md:text-base">Technical University of Kenya</span>
                        </p>
                        <p class="flex items-center">
                            <i class="fas fa-phone text-accent mr-3 w-5"></i> 
                            <span class="text-sm md:text-base">+254 700 000 000</span>
                        </p>
                        <p class="flex items-center">
                            <i class="fas fa-envelope text-accent mr-3 w-5"></i> 
                            <span class="text-sm md:text-base">emeal@tukenya.ac.ke</span>
                        </p>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4 relative pb-2 after:absolute after:left-0 after:bottom-0 after:w-10 after:h-1 after:bg-accent">Quick Links</h3>
                    <ul class="space-y-2">
                        @foreach([
                            ['url' => '/', 'icon' => 'home', 'text' => 'Home'],
                            ['url' => '/menu', 'icon' => 'utensils', 'text' => 'Menu'],
                            ['url' => '/about', 'icon' => 'info-circle', 'text' => 'About Us'],
                            ['url' => '/login', 'icon' => 'sign-in-alt', 'text' => 'Login'],
                            ['url' => '/register', 'icon' => 'user-plus', 'text' => 'Register']
                        ] as $link)
                            <li>
                                <a href="{{ url($link['url']) }}" class="flex items-center hover:text-accent transition">
                                    <i class="fas fa-{{ $link['icon'] }} text-accent mr-3 w-5"></i>
                                    <span class="text-sm md:text-base">{{ $link['text'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Social & Hours -->
                <div>
                    <h3 class="text-lg font-bold mb-4 relative pb-2 after:absolute after:left-0 after:bottom-0 after:w-10 after:h-1 after:bg-accent">Follow Us</h3>
                    <div class="flex space-x-3 mb-6">
                        @foreach(['facebook-f', 'twitter', 'instagram', 'linkedin-in'] as $social)
                            <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-accent hover:text-primary transition">
                                <i class="fab fa-{{ $social }} text-sm"></i>
                            </a>
                        @endforeach
                    </div>
                    
                    <div class="space-y-2">
                        <p class="flex items-center text-sm md:text-base">
                            <i class="fas fa-clock text-accent mr-3 w-5"></i> Mon-Fri: 8:00 AM - 8:00 PM
                        </p>
                        <p class="flex items-center text-sm md:text-base">
                            <i class="fas fa-clock text-accent mr-3 w-5"></i> Sat: 10:00 AM - 4:00 PM
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-white/20 pt-6 text-center">
                <p class="text-sm md:text-base">&copy; 2025 Technical University of Kenya - E-Meal System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu functionality
        const hamburgerButton = document.getElementById('hamburgerButton');
        const closeMenuButton = document.getElementById('closeMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileOverlay = document.getElementById('mobileOverlay');

        function openMobileMenu() {
            mobileMenu.classList.add('open');
            mobileOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.remove('open');
            mobileOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        if (hamburgerButton) {
            hamburgerButton.addEventListener('click', openMobileMenu);
        }

        if (closeMenuButton) {
            closeMenuButton.addEventListener('click', closeMobileMenu);
        }

        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', closeMobileMenu);
        }

        // Close menu when clicking on links
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });

        // User dropdown functionality for desktop
        const userMenuButton = document.getElementById('userMenuButton');
        const userDropdown = document.getElementById('userDropdown');

        if (userMenuButton && userDropdown) {
            userMenuButton.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', () => {
                userDropdown.classList.add('hidden');
            });

            // Prevent dropdown from closing when clicking inside it
            userDropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }

        // Prevent body scroll when mobile menu is open
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeMobileMenu();
            }
        });
    </script>
</body>
</html>