<!-- resources/views/admin/dashboard/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Welcome to Farm2Home Admin Panel')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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

    <!-- Total Revenue -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-rupee-sign text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Total Revenue</p>
                <p class="text-2xl font-bold">₹{{ number_format($stats['total_revenue'], 2) }}</p>
                <p class="text-sm text-green-600">
                    ₹{{ number_format($stats['monthly_revenue'], 2) }} this month
                </p>
            </div>
        </div>
    </div>

    <!-- Total Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-box text-purple-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Total Products</p>
                <p class="text-2xl font-bold">{{ $stats['total_products'] }}</p>
                <p class="text-sm text-red-600">
                    {{ $stats['low_stock_products'] }} low stock
                </p>
            </div>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-users text-amber-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500">Total Customers</p>
                <p class="text-2xl font-bold">{{ $stats['total_customers'] }}</p>
                <p class="text-sm text-gray-600">
                    {{ $stats['total_farmers'] }} farmers
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Orders Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Recent Orders</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-green-600 text-sm font-medium">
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
                            <a href="{{ route('admin.orders.show', $order->id) }}" 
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
                            <span class="px-3 py-1 rounded-full text-sm {{ $order->status_badge }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.orders.edit', $order->id) }}" 
                               class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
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
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800">Top Selling Products</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($topProducts as $product)
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded overflow-hidden mr-4">
                        <img src="{{ $product->image ? asset('storage/products/' . $product->image) : asset('images/default-product.png') }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-800">{{ $product->name }}</h4>
                        <p class="text-sm text-gray-600">{{ $product->total_quantity }} sold</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">₹{{ number_format($product->total_revenue, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Order Status Summary -->
<div class="bg-white rounded-lg shadow mb-8">
    <div class="px-6 py-4 border-b">
        <h3 class="font-semibold text-gray-800">Order Status Summary</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-yellow-600 mb-2">{{ $stats['pending_orders'] }}</div>
                <p class="text-yellow-700 font-medium">Pending</p>
            </div>
            <div class="bg-blue-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $stats['pending_orders'] }}</div>
                <p class="text-blue-700 font-medium">Processing</p>
            </div>
            <div class="bg-indigo-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-indigo-600 mb-2">0</div>
                <p class="text-indigo-700 font-medium">Out for Delivery</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">{{ $stats['delivered_orders'] }}</div>
                <p class="text-green-700 font-medium">Delivered</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <a href="{{ route('admin.orders.create') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-plus text-blue-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">Add Order</h3>
        <p class="text-gray-600 text-sm">Create new order manually</p>
    </a>
    
    <a href="{{ route('admin.products.create') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-box text-green-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">Add Product</h3>
        <p class="text-gray-600 text-sm">Add new product to catalog</p>
    </a>
    
    <a href="{{ route('admin.reports') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-chart-bar text-purple-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">View Reports</h3>
        <p class="text-gray-600 text-sm">Sales and analytics</p>
    </a>
    
    <a href="{{ route('admin.settings') }}" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
        <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-cog text-amber-600 text-2xl"></i>
        </div>
        <h3 class="font-semibold text-gray-800 mb-2">Settings</h3>
        <p class="text-gray-600 text-sm">Configure system settings</p>
    </a>
</div>
@endsection