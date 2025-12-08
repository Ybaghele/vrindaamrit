<!-- resources/views/admin/orders/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Orders Management')
@section('page-title', 'Orders')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <!-- Filters and Search -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
        <div class="mb-4 md:mb-0">
            <h2 class="text-xl font-semibold text-gray-800">All Orders</h2>
            <p class="text-gray-600">Manage customer orders</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <!-- Search -->
            <div class="relative">
                <input type="text" placeholder="Search orders..." 
                       class="border border-gray-300 rounded-lg px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button class="absolute right-3 top-2 text-gray-400">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            
            <!-- Status Filter -->
            <select class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="processing">Processing</option>
                <option value="out_for_delivery">Out for Delivery</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
    </div>
    
    <!-- Orders Table -->
    @if($orders->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($orders as $order)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                           class="font-medium text-green-600 hover:text-green-800">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $order->user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $order->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $order->created_at->format('M d, Y') }}</div>
                        <div class="text-sm text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">₹{{ number_format($order->total, 2) }}</div>
                        <div class="text-xs text-gray-500">
                            {{ $order->items->count() }} items
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-sm 
                            {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                               ($order->status == 'confirmed' ? 'bg-blue-100 text-blue-800' :
                               ($order->status == 'processing' ? 'bg-purple-100 text-purple-800' :
                               ($order->status == 'out_for_delivery' ? 'bg-indigo-100 text-indigo-800' :
                               ($order->status == 'delivered' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')))) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-sm 
                            {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 
                               ($order->payment_status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ ucfirst($order->payment_method) }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                               class="text-green-600 hover:text-green-800" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.orders.edit', $order->id) }}" 
                               class="text-blue-600 hover:text-blue-800" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.orders.update-status', $order->id) }}" 
                                  method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="text-purple-600 hover:text-purple-800" 
                                        title="Mark as Delivered">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t">
        {{ $orders->links() }}
    </div>
    @else
    <div class="text-center py-12">
        <i class="fas fa-shopping-bag text-gray-300 text-5xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-600 mb-2">No orders yet</h3>
        <p class="text-gray-500">Orders will appear here when customers place them</p>
    </div>
    @endif
</div>

<!-- Order Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600">Pending Orders</p>
                <p class="text-2xl font-bold">{{ $orders->where('status', 'pending')->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-spinner text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600">Processing</p>
                <p class="text-2xl font-bold">{{ $orders->where('status', 'processing')->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600">Delivered</p>
                <p class="text-2xl font-bold">{{ $orders->where('status', 'delivered')->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-times-circle text-red-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600">Cancelled</p>
                <p class="text-2xl font-bold">{{ $orders->where('status', 'cancelled')->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection