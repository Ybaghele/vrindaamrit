<!-- resources/views/products/show.blade.php -->
@extends('layouts.app')

@section('title', $product->name . ' - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="/" class="text-gray-700 hover:text-green-600">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-green-600">Products</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('products.category', $product->category->slug) }}" 
                           class="text-gray-700 hover:text-green-600">
                            {{ $product->category->name }}
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-500">{{ $product->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Product Images -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-4 mb-4">
                <img src="{{ $product->image_url }}" 
                     alt="{{ $product->name }}"
                     class="w-full h-96 object-cover rounded-lg">
            </div>
        </div>

        <!-- Product Details -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <!-- Category & Farmer -->
                <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">
                        {{ $product->category->name }}
                    </span>
                    <div class="text-sm text-gray-600">
                        <i class="fas fa-user-circle mr-1"></i>
                        {{ $product->farmer->farm_name ?? $product->farmer->name }}
                    </div>
                </div>

                <!-- Product Name -->
                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                
                <!-- Price -->
                <div class="mb-6">
                    <div class="flex items-center mb-2">
                        <span class="text-3xl font-bold text-gray-800">
                            ₹{{ number_format($product->price, 2) }}
                        </span>
                        @if($product->has_discount)
                        <span class="ml-3 text-xl text-gray-500 line-through">
                            ₹{{ number_format($product->compare_price, 2) }}
                        </span>
                        <span class="ml-3 bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                            Save {{ $product->discount_percentage }}%
                        </span>
                        @endif
                    </div>
                    <div class="text-gray-600">
                        per {{ $product->unit }}
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-800 mb-2">Description</h3>
                    <p class="text-gray-600">{{ $product->description }}</p>
                </div>

                <!-- Stock Status -->
                <div class="mb-6">
                    @if($product->stock_quantity > 0)
                    <div class="flex items-center text-green-600">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>In Stock ({{ $product->stock_quantity }} available)</span>
                    </div>
                    @else
                    <div class="flex items-center text-red-600">
                        <i class="fas fa-times-circle mr-2"></i>
                        <span>Out of Stock</span>
                    </div>
                    @endif
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add') }}" method="POST" class="mb-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <!-- Quantity -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Quantity</label>
                        <div class="flex items-center">
                            <button type="button" onclick="decreaseQty()" 
                                    class="px-4 py-2 border rounded-l-lg">-</button>
                            <input type="number" id="quantity" name="quantity" value="{{ $product->min_order_qty }}" 
                                   min="{{ $product->min_order_qty }}" 
                                   max="{{ $product->max_order_qty ?? 10 }}"
                                   class="w-20 text-center border-y py-2">
                            <button type="button" onclick="increaseQty()" 
                                    class="px-4 py-2 border rounded-r-lg">+</button>
                            <span class="ml-3 text-gray-600">{{ $product->unit }}</span>
                        </div>
                    </div>
                    
                    <!-- Delivery Frequency -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Delivery</label>
                        <select name="delivery_frequency" class="w-full border rounded-lg px-3 py-2">
                            <option value="once">One Time Delivery</option>
                            @if($product->is_daily)
                            <option value="daily">Daily Subscription</option>
                            @endif
                            @if($product->is_weekly)
                            <option value="weekly">Weekly Subscription</option>
                            @endif
                            <option value="monthly">Monthly Subscription</option>
                        </select>
                    </div>
                    
                    <!-- Add to Cart Button -->
                    <button type="submit" 
                            class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition mb-4"
                            {{ $product->stock_quantity == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-cart-plus mr-2"></i>
                        {{ $product->stock_quantity > 0 ? 'Add to Cart' : 'Out of Stock' }}
                    </button>
                </form>

                <!-- Product Features -->
                <div class="border-t pt-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Product Features</h3>
                    <ul class="grid grid-cols-2 gap-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Farm Fresh</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>No Preservatives</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Direct from Farmer</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            <span>Quality Guaranteed</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Related Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <a href="{{ route('products.show', $related->slug) }}">
                    <img src="{{ $related->image_url }}" 
                         alt="{{ $related->name }}"
                         class="w-full h-48 object-cover">
                </a>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2">
                        <a href="{{ route('products.show', $related->slug) }}" class="hover:text-green-600">
                            {{ $related->name }}
                        </a>
                    </h3>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-800">
                            ₹{{ number_format($related->price, 2) }}
                        </span>
                        <a href="{{ route('products.show', $related->slug) }}" 
                           class="text-green-600 hover:text-green-800">
                            View →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function increaseQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    if (input.value < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    const min = parseInt(input.min);
    if (input.value > min) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>
@endsection