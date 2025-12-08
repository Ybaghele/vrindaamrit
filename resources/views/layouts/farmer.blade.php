<!-- resources/views/layouts/farmer.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Farmer Dashboard - Farm2Home')</title>
    
    <!-- CDN Links -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .sidebar {
            transition: all 0.3s;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile Menu Button -->
    <button id="sidebarToggle" class="md:hidden fixed top-4 left-4 z-50 p-2 bg-green-600 text-white rounded-lg">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-green-800 text-white overflow-y-auto">
        <!-- Logo -->
        <div class="p-6 border-b border-green-700">
            <div class="flex items-center">
                <i class="fas fa-tractor text-green-300 text-2xl mr-3"></i>
                <div>
                    <h1 class="text-xl font-bold">Farm2Home</h1>
                    <p class="text-green-300 text-sm">Farmer Dashboard</p>
                </div>
            </div>
        </div>

        <!-- Farmer Info -->
        <div class="p-4 border-b border-green-700">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div>
                    <p class="font-medium">{{ Auth::user()->name }}</p>
                    <p class="text-green-300 text-sm">{{ Auth::user()->farm_name }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="p-4">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('farmer.dashboard') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-green-700 {{ request()->is('farmer/dashboard*') ? 'bg-green-700' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('farmer.products.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-green-700 {{ request()->is('farmer/products*') ? 'bg-green-700' : '' }}">
                        <i class="fas fa-seedling mr-3"></i>
                        My Products
                        <span class="ml-auto bg-green-600 text-xs rounded-full px-2 py-1">
                            {{ Auth::user()->products()->count() }}
                        </span>
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('farmer.orders.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-green-700 {{ request()->is('farmer/orders*') ? 'bg-green-700' : '' }}">
                        <i class="fas fa-shopping-bag mr-3"></i>
                        Orders
                        <span class="ml-auto bg-yellow-500 text-xs rounded-full px-2 py-1">
                            {{ Auth::user()->orders()->where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('farmer.orders.delivered-today') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-green-700 {{ request()->is('farmer/orders/delivered-today*') ? 'bg-green-700' : '' }}">
                        <i class="fas fa-calendar-day mr-3"></i>
                        Today's Deliveries
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('farmer.dashboard.earnings') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-green-700 {{ request()->is('farmer/earnings*') ? 'bg-green-700' : '' }}">
                        <i class="fas fa-rupee-sign mr-3"></i>
                        Earnings
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('farmer.profile.edit') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-green-700 {{ request()->is('farmer/profile*') ? 'bg-green-700' : '' }}">
                        <i class="fas fa-user-cog mr-3"></i>
                        Profile
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Footer -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-green-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center w-full p-3 rounded-lg hover:bg-green-700">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="md:ml-64 min-h-screen">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm">
            <div class="flex justify-between items-center px-6 py-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-gray-600 text-sm">@yield('page-description', 'Welcome to farmer panel')</p>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- View Store -->
                    <a href="/" target="_blank" 
                       class="text-gray-600 hover:text-green-600 font-medium">
                        <i class="fas fa-store mr-2"></i>View Store
                    </a>
                    <!-- Notifications -->
                    <div class="relative">
                        <button class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                0
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6">
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
            @endif
            
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Toggle mobile sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>