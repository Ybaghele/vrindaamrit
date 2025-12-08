<!-- resources/views/orders/show.blade.php -->
@extends('layouts.app')

@section('title', 'Order Details - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <!-- Order Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Order #{{ $order->order_number }}</h1>
                <p class="text-gray-600">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
            </div>
            <div class="mt-4 md:mt-0">
                @if($order->canBeCancelled())
                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" 
                      onsubmit="return confirm('Cancel this order?')" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-100 text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-200 transition">
                        Cancel Order
                    </button>
                </form>
                @endif
                <a href="{{ route('orders.invoice', $order->id) }}" 
                   class="bg-green-100 text-green-600 px-4 py-2 rounded-lg font-semibold hover:bg-green-200 transition ml-2">
                    Download Invoice
                </a>
            </div>
        </div>

        <!-- Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="font-semibold text-gray-700 mb-2">Order Status</h3>
                <span class="px-3 py-1 rounded-full text-sm {{ $order->status_badge }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="font-semibold text-gray-700 mb-2">Payment Status</h3>
                <span class="px-3 py-1 rounded-full text-sm {{ $order->payment_status_badge }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
                <p class="text-sm text-gray-600 mt-2">
                    {{ ucfirst($order->payment_method) }}
                </p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="font-semibold text-gray-700 mb-2">Delivery</h3>
                <p class="text-gray-800">
                    {{ $order->delivery_date->format('M d, Y') }}
                </p>
                <p class="text-sm text-gray-600">
                    {{ $order->delivery_slot == 'morning' ? 'Morning (6 AM - 10 AM)' : 'Evening (4 PM - 8 PM)' }}
                </p>
            </div>
        </div>

        <!-- Delivery Address -->
        <div class="border-t pt-6">
            <h3 class="font-semibold text-gray-800 mb-4">Delivery Address</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="font-medium">{{ $order->address->name }}</p>
                <p class="text-gray-600">{{ $order->address->phone }}</p>
                <p class="text-gray-700 mt-2">{{ $order->address->full_address }}</p>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800">Order Items ({{ $order->items->count() }})</h2>
        </div>
        
        <div class="divide-y">
            @foreach($order->items as $item)
            <div class="p-6">
                <div class="flex flex-col md:flex-row">
                    <!-- Product Image -->
                    <div class="md:w-1/6 mb-4 md:mb-0">
                        <img src="{{ $item->product->image_url }}" 
                             alt="{{ $item->product->name }}"
                             class="w-20 h-20 object-cover rounded-lg">
                    </div>
                    
                    <!-- Product Details -->
                    <div class="md:w-3/6 md:px-6">
                        <h3 class="font-semibold text-gray-800">{{ $item->product->name }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $item->product->category->name }}</p>
                        <div class="flex items-center text-sm text-gray-500">
                            <span class="mr-4">
                                Quantity: {{ $item->quantity }} {{ $item->product->unit }}
                            </span>
                            @if($item->delivery_frequency != 'once')
                            <span class="text-green-600">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ ucfirst($item->delivery_frequency) }} delivery
                            </span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Price -->
                    <div class="md:w-2/6 text-right">
                        <div class="text-lg font-semibold text-gray-800">
                            ₹{{ number_format($item->total, 2) }}
                        </div>
                        <div class="text-sm text-gray-600">
                            ₹{{ number_format($item->price, 2) }} each
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Order Summary -->
        <div class="px-6 py-4 border-t bg-gray-50">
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
                
                <div class="flex justify-between border-t pt-3">
                    <span class="text-lg font-bold text-gray-800">Total</span>
                    <span class="text-lg font-bold text-gray-800">₹{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Actions -->
    <div class="flex justify-between">
        <a href="{{ route('orders.index') }}" 
           class="text-green-600 hover:text-green-800 font-semibold">
            <i class="fas fa-arrow-left mr-2"></i>Back to Orders
        </a>
        <a href="{{ route('orders.track', $order->id) }}" 
           class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
            Track Order
        </a>
    </div>
</div>
@endsection