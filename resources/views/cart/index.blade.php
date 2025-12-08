<!-- resources/views/cart/index.blade.php -->
@extends('layouts.app')

@section('title', 'Shopping Cart - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Shopping Cart</h1>
    
    @if($cartItems->isEmpty())
    <!-- Empty Cart -->
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
        </div>
        <h2 class="text-2xl font-semibold text-gray-600 mb-4">Your cart is empty</h2>
        <p class="text-gray-500 mb-8">Add some fresh products to get started!</p>
        <a href="{{ route('products.index') }}" 
           class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Browse Products
        </a>
    </div>
    @else
    <!-- Cart Items -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Items List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Cart Header -->
                <div class="hidden md:grid grid-cols-12 gap-4 p-4 bg-gray-50 border-b">
                    <div class="col-span-5 font-semibold text-gray-700">Product</div>
                    <div class="col-span-2 font-semibold text-gray-700 text-center">Price</div>
                    <div class="col-span-2 font-semibold text-gray-700 text-center">Quantity</div>
                    <div class="col-span-2 font-semibold text-gray-700 text-center">Total</div>
                    <div class="col-span-1"></div>
                </div>
                
                <!-- Cart Items -->
                @foreach($cartItems as $item)
                <div class="p-4 border-b">
                    <div class="flex flex-col md:grid md:grid-cols-12 gap-4 items-center">
                        <!-- Product Info -->
                        <div class="md:col-span-5 flex items-center">
                            <div class="w-20 h-20 rounded overflow-hidden mr-4 flex-shrink-0">
                                <img src="{{ $item->product->image_url }}" 
                                     alt="{{ $item->product->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    {{ $item->product->name }}
                                </h3>
                                <p class="text-sm text-gray-600">
                                    {{ $item->product->category->name }}
                                </p>
                                @if($item->delivery_frequency != 'once')
                                <p class="text-sm text-green-600">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ ucfirst($item->delivery_frequency) }} Delivery
                                </p>
                                @endif
                                @if($item->customizations)
                                <p class="text-sm text-gray-500">
                                    {{ ucfirst($item->customizations['type'] ?? '') }}
                                </p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Price -->
                        <div class="md:col-span-2 text-center">
                            <span class="font-semibold text-gray-800">
                                ₹{{ number_format($item->price, 2) }}
                            </span>
                            <div class="text-sm text-gray-500">
                                per {{ $item->product->unit }}
                            </div>
                        </div>
                        
                        <!-- Quantity -->
                        <div class="md:col-span-2">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center justify-center">
                                @csrf
                                @method('PUT')
                                <div class="flex items-center">
                                    <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()" 
                                            class="px-2 py-1 border rounded-l-lg">
                                        -
                                    </button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" 
                                           max="{{ $item->product->max_order_qty ?? 10 }}"
                                           class="w-12 text-center border-y py-1">
                                    <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()" 
                                            class="px-2 py-1 border rounded-r-lg">
                                        +
                                    </button>
                                </div>
                                <button type="submit" class="ml-2 text-green-600 hover:text-green-800">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </form>
                        </div>
                        
                        <!-- Total -->
                        <div class="md:col-span-2 text-center">
                            <span class="font-bold text-gray-800">
                                ₹{{ number_format($item->total, 2) }}
                            </span>
                        </div>
                        
                        <!-- Remove -->
                        <div class="md:col-span-1">
                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
                
                <!-- Cart Actions -->
                <div class="p-4 flex justify-between">
                    <a href="{{ route('products.index') }}" 
                       class="text-green-600 hover:text-green-800 font-semibold">
                        <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="text-red-600 hover:text-red-800 font-semibold"
                                onclick="return confirm('Clear all items from cart?')">
                            <i class="fas fa-trash mr-2"></i>Clear Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    <!-- Subtotal -->
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">₹{{ number_format($subtotal, 2) }}</span>
                    </div>
                    
                    <!-- Delivery -->
                    <div class="flex justify-between">
                        <span class="text-gray-600">Delivery Charge</span>
                        <span class="font-semibold">
                            @if($deliveryCharge == 0)
                            <span class="text-green-600">FREE</span>
                            @else
                            ₹{{ number_format($deliveryCharge, 2) }}
                            @endif
                        </span>
                    </div>
                    
                    <!-- Discount -->
                    <div class="flex justify-between">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-semibold text-green-600">-₹0.00</span>
                    </div>
                    
                    <!-- Total -->
                    <div class="flex justify-between border-t pt-4">
                        <span class="text-lg font-bold text-gray-800">Total</span>
                        <span class="text-lg font-bold text-gray-800">
                            ₹{{ number_format($total, 2) }}
                        </span>
                    </div>
                </div>
                
                <!-- Delivery Info -->
                <div class="mb-6 p-4 bg-green-50 rounded-lg">
                    <p class="text-sm text-green-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        Free delivery on orders above ₹500
                    </p>
                </div>
                
                <!-- Checkout Button -->
                <a href="{{ route('checkout') }}" 
                   class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition mb-4">
                    Proceed to Checkout
                </a>
                
                <!-- Payment Methods -->
                <div class="text-center">
                    <p class="text-sm text-gray-600 mb-2">We accept</p>
                    <div class="flex justify-center space-x-4">
                        <i class="fab fa-cc-visa text-2xl text-blue-600"></i>
                        <i class="fab fa-cc-mastercard text-2xl text-red-600"></i>
                        <i class="fab fa-cc-amex text-2xl text-blue-800"></i>
                        <i class="fas fa-university text-2xl text-green-700"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection