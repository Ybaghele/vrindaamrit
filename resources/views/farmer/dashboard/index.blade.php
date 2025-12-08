<!-- resources/views/farmer/dashboard/index.blade.php -->
@extends('layouts.farmer')

@section('title', 'Farmer Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Welcome back, ' . $farmer->name)

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-seedling text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">My Products</p>
                <p class="text-2xl font-bold">{{ $stats['total_products'] }}</p>
                <p class="text-sm text-green-600">
                    {{ $stats['active_products'] }} active
                </p>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Total Orders</p>
                <p class="text-2xl font-bold">{{ $stats['total_orders'] }}</p>
                <p class="text-sm text-green-600">
                    <i class="fas fa-arrow-up"></i> {{ $stats['today_orders'] }} today
                </p>
            </div>
        </div>
    </div>

    <!-- Total Earnings -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-rupee-sign text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Total Earnings</p>
                <p class="text-2xl font-bold">₹{{ number_format($stats['total_earnings'], 2) }}</p>
                <p class="text-sm text-green-600">
                    ₹{{ number_format($stats['monthly_earnings'], 2) }} this month
                </p>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-clock text-red-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Pending Orders</p>
                <p class="text-2xl font-bold">{{ $stats['pending_orders'] }}</p>
                <a href="{{ route('farmer.orders.index') }}?status=pending" 
                   class="text-sm text-red-600 hover:text-red-800">
                    View all →
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Two Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Recent Orders</h3>
            <a href="{{ route('farmer.orders.index') }}" class="text-green-600 text-sm font-medium">
                View All →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentOrders as $order)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('farmer.orders.show', $order->id) }}" 
                               class="text-green-600 hover:text-green-800 font-medium">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $order->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            ₹{{ number_format($order->total, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-sm 
                                {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($order->status == 'confirmed' ? 'bg-blue-100 text-blue-800' :
                                   ($order->status == 'delivered' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('farmer.orders.show', $order->id) }}" 
                               class="text-green-600 hover:text-green-800">
                                View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Selling Products -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Top Selling Products</h3>
            <a href="{{ route('farmer.products.index') }}" class="text-green-600 text-sm font-medium">
                View All →
            </a>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($topProducts as $product)
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded overflow-hidden mr-4">
                        <img src="{{ $product->image_url }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-800">{{ $product->name }}</h4>
                        <div class="flex items-center text-sm text-gray-600">
                            <span class="mr-4">₹{{ number_format($product->price, 2) }}</span>
                            <span class="text-green-600">
                                <i class="fas fa-shopping-cart mr-1"></i>
                                {{ $product->total_sold ?? 0 }} sold
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">₹{{ number_format($product->order_items_sum_total ?? 0, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
@if($lowStockProducts->count() > 0)
<div class="bg-white rounded-lg shadow mt-8">
    <div class="px-6 py-4 border-b">
        <h3 class="font-semibold text-gray-800 flex items-center">
            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
            Low Stock Alert
        </h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($lowStockProducts as $product)
            <div class="border border-red-200 rounded-lg p-4 bg-red-50">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-medium text-gray-800">{{ $product->name }}</h4>
                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-sm font-bold">
                        {{ $product->stock_quantity }} left
                    </span>
                </div>
                <p class="text-sm text-gray-600 mb-3">Only {{ $product->stock_quantity }} {{ $product->unit }} in stock</p>
                <a href="{{ route('farmer.products.edit', $product->id) }}" 
                   class="text-red-600 hover:text-red-800 text-sm font-medium">
                    <i class="fas fa-edit mr-1"></i>Update Stock
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
    <a href="{{ route('farmer.products.create') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-plus text-green-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">Add Product</h3>
        <p class="text-gray-600 text-sm">Add new product to sell</p>
    </a>
    
    <a href="{{ route('farmer.orders.delivered-today') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-calendar-day text-blue-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">Today's Deliveries</h3>
        <p class="text-gray-600 text-sm">View today's delivery schedule</p>
    </a>
    
    <a href="{{ route('farmer.dashboard.earnings') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-chart-line text-yellow-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">View Earnings</h3>
        <p class="text-gray-600 text-sm">Check your earnings & reports</p>
    </a>
    
    <a href="{{ route('farmer.profile.edit') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-user-edit text-purple-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">Update Profile</h3>
        <p class="text-gray-600 text-sm">Update farm & contact details</p>
    </a>
</div>
@endsection