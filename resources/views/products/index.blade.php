<!-- resources/views/products/index.blade.php -->
@extends('layouts.app')

@section('title', 'Products - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-8 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Fresh Farm Products</h1>
                <p class="text-gray-600">Direct from farmers to your home</p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="relative">
                    <input type="text" placeholder="Search products..." 
                           class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    <button class="absolute right-3 top-2 text-gray-400">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Filter -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-4 mb-6">
            <a href="{{ route('products.index') }}" 
               class="px-4 py-2 rounded-lg {{ !request('type') ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                All Products
            </a>
            <a href="{{ route('products.type', 'milk') }}" 
               class="px-4 py-2 rounded-lg {{ request('type') == 'milk' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                <i class="fas fa-wine-bottle mr-2"></i>Milk & Dairy
            </a>
            <a href="{{ route('products.type', 'vegetable') }}" 
               class="px-4 py-2 rounded-lg {{ request('type') == 'vegetable' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                <i class="fas fa-carrot mr-2"></i>Vegetables
            </a>
            <a href="{{ route('products.type', 'grain') }}" 
               class="px-4 py-2 rounded-lg {{ request('type') == 'grain' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                <i class="fas fa-wheat-alt mr-2"></i>Grains
            </a>
        </div>

        <!-- Sub-categories -->
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $category)
            <a href="{{ route('products.category', $category->slug) }}" 
               class="px-3 py-1 bg-white border border-gray-200 rounded-full hover:border-green-500 hover:text-green-600 transition">
                {{ $category->name }}
            </a>
            @endforeach
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
            <!-- Product Image -->
            <div class="relative h-48 overflow-hidden">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                     class="w-full h-full object-cover">
                
                @if($product->is_featured)
                <span class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 text-xs rounded">
                    Featured
                </span>
                @endif
                
                @if($product->has_discount)
                <span class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 text-xs rounded">
                    {{ $product->discount_percentage }}% OFF
                </span>
                @endif
            </div>

            <!-- Product Info -->
            <div class="p-4">
                <!-- Category -->
                <div class="text-xs text-gray-500 mb-1">
                    {{ $product->category->name }}
                </div>
                
                <!-- Name -->
                <h3 class="font-semibold text-gray-800 mb-2">
                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-green-600">
                        {{ $product->name }}
                    </a>
                </h3>
                
                <!-- Farmer -->
                <div class="flex items-center text-sm text-gray-600 mb-3">
                    <i class="fas fa-user-circle mr-2"></i>
                    {{ $product->farmer->farm_name ?? $product->farmer->name }}
                </div>
                
                <!-- Price -->
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-lg font-bold text-gray-800">
                            ₹{{ number_format($product->price, 2) }}
                        </span>
                        @if($product->has_discount)
                        <span class="text-sm text-gray-500 line-through ml-2">
                            ₹{{ number_format($product->compare_price, 2) }}
                        </span>
                        @endif
                        <div class="text-sm text-gray-500">
                            per {{ $product->unit }}
                        </div>
                    </div>
                    
                    <!-- Stock Status -->
                    <div class="text-sm">
                        @if($product->stock_quantity > 0)
                        <span class="text-green-600">
                            <i class="fas fa-check-circle"></i> In Stock
                        </span>
                        @else
                        <span class="text-red-600">
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Add to Cart -->
                <button class="add-to-cart w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition"
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->name }}"
                        data-product-price="{{ $product->price }}"
                        data-product-unit="{{ $product->unit }}">
                    <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>

<!-- Add to Cart Modal -->
<div id="cartModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
            <div class="p-6">
                <h3 class="text-xl font-semibold mb-4">Add to Cart</h3>
                
                <form id="cartForm">
                    @csrf
                    <input type="hidden" id="product_id" name="product_id">
                    
                    <!-- Quantity -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Quantity</label>
                        <div class="flex items-center">
                            <button type="button" id="decreaseQty" class="px-3 py-1 border rounded-l-lg">-</button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" 
                                   class="w-16 text-center border-y py-1">
                            <button type="button" id="increaseQty" class="px-3 py-1 border rounded-r-lg">+</button>
                            <span class="ml-2 text-gray-600" id="productUnit"></span>
                        </div>
                    </div>
                    
                    <!-- Frequency (for subscription items) -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Delivery Frequency</label>
                        <select name="delivery_frequency" class="w-full border rounded-lg px-3 py-2">
                            <option value="once">One Time</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    
                    <!-- Customizations (for milk) -->
                    <div id="customizations" class="mb-4 hidden">
                        <label class="block text-gray-700 mb-2">Customize</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="milk_type" value="regular" checked class="mr-2">
                                <span>Regular</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="milk_type" value="boiled" class="mr-2">
                                <span>Boiled (+₹5)</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex gap-4">
                        <button type="button" onclick="closeCartModal()" 
                                class="flex-1 border border-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="flex-1 bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                            Add to Cart
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Quantity controls
document.getElementById('increaseQty').addEventListener('click', function() {
    const input = document.getElementById('quantity');
    input.value = parseInt(input.value) + 1;
});

document.getElementById('decreaseQty').addEventListener('click', function() {
    const input = document.getElementById('quantity');
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
    }
});

// Add to Cart buttons
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        const productName = this.getAttribute('data-product-name');
        const productPrice = this.getAttribute('data-product-price');
        const productUnit = this.getAttribute('data-product-unit');
        
        document.getElementById('product_id').value = productId;
        document.getElementById('productUnit').textContent = productUnit;
        
        // Show customizations for milk products
        if (productName.toLowerCase().includes('milk')) {
            document.getElementById('customizations').classList.remove('hidden');
        } else {
            document.getElementById('customizations').classList.add('hidden');
        }
        
        document.getElementById('cartModal').classList.remove('hidden');
    });
});

// Close modal
function closeCartModal() {
    document.getElementById('cartModal').classList.add('hidden');
}

// Form submission
document.getElementById('cartForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeCartModal();
            // Show success message
            alert('Product added to cart!');
            // Update cart count
            if (data.cart_count) {
                // Update cart count in navbar
            }
        } else {
            alert(data.message || 'Error adding to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding to cart');
    });
});

// Close modal when clicking outside
document.getElementById('cartModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCartModal();
    }
});
</script>
@endsection