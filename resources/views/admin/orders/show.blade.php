<!-- resources/views/admin/orders/show.blade.php -->
@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order: ' . $order->order_number)

@section('content')
@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Order Details -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Order Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Order #{{ $order->order_number }}</h1>
                    <p class="text-gray-600">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('admin.orders.edit', $order->id) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-edit mr-2"></i>Edit Order
                    </a>
                </div>
            </div>
            
            <!-- Status Update Form -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-gray-800 mb-4">Update Order Status</h3>
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="flex items-center space-x-4">
                    @csrf
                    <select name="status" class="flex-1 border border-gray-300 rounded-lg px-3 py-2">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition">
                        Update
                    </button>
                </form>
            </div>
            
            <!-- Customer Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-800 mb-4">Customer Information</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">Name:</span> {{ $order->user->name }}</p>
                        <p><span class="text-gray-600">Email:</span> {{ $order->user->email }}</p>
                        <p><span class="text-gray-600">Phone:</span> {{ $order->user->phone }}</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-800 mb-4">Delivery Information</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">Date:</span> {{ $order->delivery_date->format('M d, Y') }}</p>
                        <p><span class="text-gray-600">Slot:</span> 
                            {{ $order->delivery_slot == 'morning' ? 'Morning (6 AM - 10 AM)' : 'Evening (4 PM - 8 PM)' }}
                        </p>
                        <p><span class="text-gray-600">Address:</span> {{ $order->address->short_address }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-4">Order Items ({{ $order->items->count() }})</h3>
                <div class="bg-gray-50 rounded-lg overflow-hidden">
                    @foreach($order->items as $item)
                    <div class="p-4 border-b last:border-b-0">
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded overflow-hidden mr-4">
                                <img src="{{ $item->product->image_url }}" 
                                     alt="{{ $item->product->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-800">{{ $item->product->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $item->product->category->name }}</p>
                                <div class="flex items-center text-sm text-gray-500 mt-1">
                                    <span class="mr-4">Quantity: {{ $item->quantity }} {{ $item->product->unit }}</span>
                                    @if($item->delivery_frequency != 'once')
                                    <span class="text-green-600">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        {{ ucfirst($item->delivery_frequency) }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-gray-800">₹{{ number_format($item->total, 2) }}</div>
                                <div class="text-sm text-gray-600">₹{{ number_format($item->price, 2) }} each</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="font-semibold text-gray-800 mb-4">Order Summary</h3>
                <div class="max-w-md ml-auto">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Delivery Charge</span>
                        <span class="font-semibold">
                            @if($order->delivery_charge == 0)
                            <span class="text-green-600">FREE</span>
                            @else
                            ₹{{ number_format($order->delivery_charge, 2) }}
                            @endif
                        </span>
                    </div>
                    
                    @if($order->discount > 0)
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-semibold text-green-600">-₹{{ number_format($order->discount, 2) }}</span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between border-t pt-3 mt-3">
                        <span class="text-lg font-bold text-gray-800">Total</span>
                        <span class="text-lg font-bold text-gray-800">₹{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Order Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Order Status</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-gray-600 mb-1">Current Status</p>
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                           ($order->status == 'confirmed' ? 'bg-blue-100 text-blue-800' :
                           ($order->status == 'processing' ? 'bg-purple-100 text-purple-800' :
                           ($order->status == 'out_for_delivery' ? 'bg-indigo-100 text-indigo-800' :
                           ($order->status == 'delivered' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')))) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                
                <div>
                    <p class="text-gray-600 mb-1">Payment Status</p>
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 
                           ($order->payment_status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
                
                <div>
                    <p class="text-gray-600 mb-1">Payment Method</p>
                    <p class="font-medium">{{ ucfirst($order->payment_method) }}</p>
                </div>
            </div>
        </div>
        
        <!-- Delivery Address -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Delivery Address</h3>
            <div class="space-y-2">
                <p class="font-medium">{{ $order->address->name }}</p>
                <p class="text-gray-600">{{ $order->address->phone }}</p>
                <p class="text-gray-700">{{ $order->address->address_line1 }}</p>
                @if($order->address->address_line2)
                <p class="text-gray-700">{{ $order->address->address_line2 }}</p>
                @endif
                <p class="text-gray-700">
                    {{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->pincode }}
                </p>
                @if($order->address->landmark)
                <p class="text-gray-600 text-sm">Near {{ $order->address->landmark }}</p>
                @endif
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.orders.edit', $order->id) }}" 
                   class="flex items-center p-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-edit mr-3"></i>
                    <span>Edit Order</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" 
                   class="flex items-center p-3 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-list mr-3"></i>
                    <span>All Orders</span>
                </a>
                <a href="tel:{{ $order->user->phone }}" 
                   class="flex items-center p-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                    <i class="fas fa-phone mr-3"></i>
                    <span>Call Customer</span>
                </a>
            </div>
        </div>
        
        <!-- Order Notes -->
        @if($order->notes)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Order Notes</h3>
            <p class="text-gray-700">{{ $order->notes }}</p>
        </div>
        @endif
    </div>
</div>
@endsection