<!-- resources/views/dashboard/customer.blade.php -->
@extends('layouts.app')

@section('title', 'Customer Dashboard - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl p-6 text-white mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="text-green-100">Fresh products are waiting for you</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('products.index') }}" class="bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-green-50 transition">
                    <i class="fas fa-shopping-cart mr-2"></i>Shop Now
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Active Orders</p>
                    <p class="text-2xl font-bold">3</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Subscription</p>
                    <p class="text-2xl font-bold">Active</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-truck text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Next Delivery</p>
                    <p class="text-2xl font-bold">Tomorrow</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-wallet text-amber-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Wallet Balance</p>
                    <p class="text-2xl font-bold">₹1,250</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Recent Orders</h2>
            <a href="{{ route('orders.index') }}" class="text-green-600 hover:text-green-800 font-semibold">
                View All →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse(Auth::user()->orders()->latest()->take(5)->get() as $order)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('orders.show', $order->id) }}" 
                               class="text-green-600 hover:text-green-800">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $order->created_at->format('M d, Y') }}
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
                            <a href="{{ route('orders.show', $order->id) }}" 
                               class="text-green-600 hover:text-green-800">
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No orders yet. <a href="{{ route('products.index') }}" class="text-green-600">Start shopping!</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('products.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-store text-blue-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-2">Browse Products</h3>
            <p class="text-gray-600 text-sm">Shop fresh items</p>
        </a>
        
        <a href="{{ route('customer.subscription') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calendar-alt text-green-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-2">My Subscription</h3>
            <p class="text-gray-600 text-sm">Manage delivery schedule</p>
        </a>
        
        <a href="{{ route('profile.edit') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-cog text-purple-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-2">Profile Settings</h3>
            <p class="text-gray-600 text-sm">Update your details</p>
        </a>
        
        <a href="" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-headset text-red-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-2">Support</h3>
            <p class="text-gray-600 text-sm">Need help?</p>
        </a>
    </div>
</div>
@endsection