<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Farm2Home - Fresh Farm Products')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Vite for CSS/JS -->
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
    <link href="{{ asset('build/assets/app-C7dCMJFN.css') }}" rel="stylesheet">
    <script src="{{ asset('build/assets/app-kGY04szw.js') }}"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-2">
                    <i class="fas fa-seedling text-green-600 text-2xl"></i>
                    <span class="text-2xl font-bold text-gray-800">Farm2Home Vrinda</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-green-600 font-medium">Home</a>
                    <a href="#products" class="text-gray-700 hover:text-green-600 font-medium">Products</a>
                    <a href="#how-it-works" class="text-gray-700 hover:text-green-600 font-medium">How It Works</a>
                    <a href="#subscription" class="text-gray-700 hover:text-green-600 font-medium">Subscription</a>
                    <a href="#contact" class="text-gray-700 hover:text-green-600 font-medium">Contact</a>
                    <!-- After login dropdown or before login links -->
                    @auth
                        <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-green-600">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                
                            </span>
                        </a>
                    @else
                        <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-green-600">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                    @endauth

                    <!-- Auth Links (will be dynamic later) -->
                    <div class="flex items-center space-x-4">
                    @auth
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-green-600">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-green-600"></i>
                                </div>
                                <span>{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false" 
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                @if(Auth::user()->user_type === 'farmer')
                                    <a href="{{ route('farmer.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50">
                                        <i class="fas fa-tractor mr-2"></i> Farmer Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50">
                                        <i class="fas fa-home mr-2"></i> Customer Dashboard
                                    </a>
                                @endif
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50">
                                    <i class="fas fa-user-circle mr-2"></i> My Profile
                                </a>
                                <a href="{{ route('customer.orders') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50">
                                    <i class="fas fa-shopping-bag mr-2"></i> My Orders
                                </a>
                                <hr class="my-2">
                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-green-600">Login</a>
                        <a href="{{ route('register') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            Sign Up
                        </a>
                    @endauth
                </div>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu (Hidden by default) -->
            <div id="mobile-menu" class="md:hidden hidden py-4 border-t">
                <a href="/" class="block py-2 text-gray-700 hover:text-green-600">Home</a>
                <a href="#products" class="block py-2 text-gray-700 hover:text-green-600">Products</a>
                <a href="#how-it-works" class="block py-2 text-gray-700 hover:text-green-600">How It Works</a>
                <a href="#subscription" class="block py-2 text-gray-700 hover:text-green-600">Subscription</a>
                <a href="#contact" class="block py-2 text-gray-700 hover:text-green-600">Contact</a>
                <div class="pt-4 border-t">
                    <a href="{{ route('login') }}" class="block py-2 text-gray-700 hover:text-green-600">Login</a>
                    <a href="{{ route('register') }}" class="block py-2 text-green-600 font-medium">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-seedling text-green-400 text-2xl"></i>
                        <span class="text-xl font-bold">Farm2Home</span>
                    </div>
                    <p class="text-gray-300">Fresh farm products delivered to your doorstep. Daily milk, vegetables, and grains.</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-300 hover:text-white">Home</a></li>
                        <li><a href="#products" class="text-gray-300 hover:text-white">Products</a></li>
                        <li><a href="#how-it-works" class="text-gray-300 hover:text-white">How It Works</a></li>
                        <li><a href="#subscription" class="text-gray-300 hover:text-white">Subscription Plans</a></li>
                    </ul>
                </div>

                <!-- Products -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Our Products</h3>
                    <ul class="space-y-2">
                        <li><a href="#milk" class="text-gray-300 hover:text-white">Milk & Dairy</a></li>
                        <li><a href="#vegetables" class="text-gray-300 hover:text-white">Fresh Vegetables</a></li>
                        <li><a href="#grains" class="text-gray-300 hover:text-white">Quality Grains</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-phone text-green-400"></i>
                            <span class="text-gray-300">+91 9876543210</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-envelope text-green-400"></i>
                            <span class="text-gray-300">hello@farm2home.com</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-map-marker-alt text-green-400"></i>
                            <span class="text-gray-300">Delhi, India</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Farm2Home. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Mobile Menu -->
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
            
            // Toggle icon
            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    </script>
</body>
</html>