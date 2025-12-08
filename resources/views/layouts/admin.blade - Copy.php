<!-- resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Farm2Home')</title>
    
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
<body class="bg-gray-100">
    <!-- Mobile Menu Button -->
    <button id="sidebarToggle" class="md:hidden fixed top-4 left-4 z-50 p-2 bg-gray-800 text-white rounded-lg">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar fixed inset-y-0 left-0 z-40 w-64 bg-gray-900 text-white overflow-y-auto">
        <!-- Logo -->
        <div class="p-6 border-b border-gray-800">
            <div class="flex items-center">
                <i class="fas fa-seedling text-green-400 text-2xl mr-3"></i>
                <div>
                    <h1 class="text-xl font-bold">Farm2Home</h1>
                    <p class="text-gray-400 text-sm">Admin Panel</p>
                </div>
            </div>
        </div>

        <!-- Admin Info -->
        <div class="p-4 border-b border-gray-800">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div>
                    <p class="font-medium">{{ Auth::user()->name }}</p>
                    <p class="text-gray-400 text-sm">{{ Auth::user()->role ?? 'Admin' }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="p-4">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                </li>
                
                <!-- Orders -->
                <li>
                    <a href="{{ route('admin.orders.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-shopping-bag mr-3"></i>
                        Orders
                        <span class="ml-auto bg-red-500 text-xs rounded-full px-2 py-1">
                            {{ App\Models\Order::where('status', 'pending')->count() }}
                        </span>
                    </a>
                </li>
                
                <!-- Products -->
                <li>
                    <a href="{{ route('admin.products.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.products.*') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-box mr-3"></i>
                        Products
                    </a>
                </li>
                
                <!-- Categories -->
                <li>
                    <a href="{{ route('admin.categories.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-tags mr-3"></i>
                        Categories
                    </a>
                </li>
                
                <!-- Customers -->
                <li>
                    <a href="{{ route('admin.customers.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.customers.*') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-users mr-3"></i>
                        Customers
                    </a>
                </li>
                
                <!-- Farmers -->
                <li>
                    <a href="{{ route('admin.farmers.index') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.farmers.*') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-tractor mr-3"></i>
                        Farmers
                    </a>
                </li>
                
                <!-- Reports -->
                <li>
                    <a href="{{ route('admin.reports') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.reports') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-chart-bar mr-3"></i>
                        Reports
                    </a>
                </li>
                
                <!-- Settings -->
                <li>
                    <a href="{{ route('admin.settings') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.settings') ? 'bg-gray-800' : '' }}">
                        <i class="fas fa-cog mr-3"></i>
                        Settings
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Footer -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center w-full p-3 rounded-lg hover:bg-gray-800">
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
                    <p class="text-gray-600 text-sm">@yield('page-description', 'Welcome to admin panel')</p>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button id="notificationBtn" class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                3
                            </span>
                        </button>
                        <!-- Notification Dropdown -->
                        <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg py-2 z-50">
                            <div class="px-4 py-2 border-b">
                                <h3 class="font-semibold">Notifications</h3>
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                <!-- Notification items -->
                                <a href="#" class="block px-4 py-3 hover:bg-gray-100 border-b">
                                    <p class="font-medium">New order received</p>
                                    <p class="text-sm text-gray-600">Order #ORD-1234</p>
                                    <p class="text-xs text-gray-500">2 minutes ago</p>
                                </a>
                            </div>
                            <div class="px-4 py-2 border-t">
                                <a href="#" class="text-green-600 text-sm font-medium">View all notifications</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="relative">
                        <button id="userMenuBtn" class="flex items-center text-gray-600 hover:text-gray-900">
                            <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center mr-2">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ml-2 text-sm"></i>
                        </button>
                        <!-- User Dropdown -->
                        <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                            <a href="{{ route('admin.profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user-circle mr-2"></i>Profile
                            </a>
                            <a href="{{ route('admin.settings') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i>Settings
                            </a>
                            <hr class="my-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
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

        // Toggle notifications dropdown
        document.getElementById('notificationBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('notificationDropdown').classList.toggle('hidden');
        });

        // Toggle user menu dropdown
        document.getElementById('userMenuBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('userMenuDropdown').classList.toggle('hidden');
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            document.getElementById('notificationDropdown').classList.add('hidden');
            document.getElementById('userMenuDropdown').classList.add('hidden');
        });

        // Prevent dropdowns from closing when clicking inside
        document.querySelectorAll('#notificationDropdown, #userMenuDropdown').forEach(dropdown => {
            dropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    </script>
</body>
</html>