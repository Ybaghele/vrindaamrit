<!-- resources/views/farmer/products/show.blade.php -->
@extends('layouts.farmer')

@section('title', 'Product Details')
@section('page-title', 'Product: ' . $product->name)
@section('page-description', 'View product details and performance')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Product Details -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h1>
                    <div class="flex items-center mt-2 space-x-3">
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm">
                            {{ $product->category->name }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-sm {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        @if($product->is_featured)
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">
                            Featured
                        </span>
                        @endif
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('farmer.products.edit', $product->id) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('farmer.products.index') }}" 
                       class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
            
            <!-- Product Image -->
            <div class="mb-6">
                <img src="{{ $product->image_url }}" 
                     alt="{{ $product->name }}"
                     class="w-full h-96 object-cover rounded-lg">
            </div>
            
            <!-- Description -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-2">Description</h3>
                <p class="text-gray-600">{{ $product->description ?? 'No description provided.' }}</p>
            </div>
            
            <!-- Product Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-700 mb-3">Pricing & Inventory</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Price:</span>
                            <span class="font-bold text-green-600">₹{{ number_format($product->price, 2) }}</span>
                        </div>
                        @if($product->compare_price && $product->compare_price > $product->price)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Compare Price:</span>
                            <span class="text-gray-500 line-through">₹{{ number_format($product->compare_price, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Discount:</span>
                            <span class="font-bold text-red-600">
                                {{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}% OFF
                            </span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Unit:</span>
                            <span class="font-medium">{{ $product->unit }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Stock Quantity:</span>
                            <span class="font-bold {{ $product->stock_quantity > 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Min Order:</span>
                            <span class="font-medium">{{ $product->min_order_qty }} {{ $product->unit }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-700 mb-3">Sales Performance</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Sold:</span>
                            <span class="font-bold">{{ $product->orderItems->sum('quantity') ?? 0 }} {{ $product->unit }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Orders:</span>
                            <span class="font-bold">{{ $product->orderItems->count() ?? 0 }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Revenue:</span>
                            <span class="font-bold text-green-600">
                                ₹{{ number_format($product->orderItems->sum('total') ?? 0, 2) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Created:</span>
                            <span class="font-medium">{{ $product->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium">{{ $product->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders for this Product -->
            @if($product->orderItems->count() > 0)
            <div class="mt-6">
                <h3 class="font-semibold text-gray-800 mb-4">Recent Orders</h3>
                <div class="bg-gray-50 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($product->orderItems->take(5) as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('farmer.orders.show', $item->order_id) }}" 
                                           class="text-green-600 hover:text-green-800">
                                            {{ $item->order->order_number ?? 'N/A' }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $item->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $item->quantity }} {{ $product->unit }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        ₹{{ number_format($item->total, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 rounded-full text-xs 
                                            {{ $item->order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                               ($item->order->status == 'delivered' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800') }}">
                                            {{ $item->order->status ?? 'N/A' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('farmer.products.edit', $product->id) }}" 
                   class="flex items-center p-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-edit mr-3"></i>
                    <span>Edit Product</span>
                </a>
                <form action="{{ route('farmer.products.update-stock', $product->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="stock_quantity" value="{{ $product->stock_quantity + 10 }}">
                    <button type="submit" 
                            class="flex items-center w-full p-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                        <i class="fas fa-boxes mr-3"></i>
                        <span>Add 10 to Stock</span>
                    </button>
                </form>
                <a href="{{ route('farmer.products.index') }}" 
                   class="flex items-center p-3 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-list mr-3"></i>
                    <span>All Products</span>
                </a>
                <a href="{{ route('farmer.products.create') }}" 
                   class="flex items-center p-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                    <i class="fas fa-plus mr-3"></i>
                    <span>Add New Product</span>
                </a>
            </div>
        </div>
        
        <!-- Product Settings -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Product Settings</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Daily Delivery:</span>
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $product->is_daily ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $product->is_daily ? 'Yes' : 'No' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Weekly Subscription:</span>
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $product->is_weekly ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $product->is_weekly ? 'Yes' : 'No' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Featured:</span>
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $product->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $product->is_featured ? 'Yes' : 'No' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Status:</span>
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Stock Management -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Update Stock</h3>
            <form action="{{ route('farmer.products.update-stock', $product->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="new_stock" class="block text-gray-700 mb-2">New Stock Quantity</label>
                    <input type="number" id="new_stock" name="stock_quantity" 
                           value="{{ $product->stock_quantity }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <button type="submit" 
                        class="w-full bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700 transition">
                    Update Stock
                </button>
            </form>
        </div>
        
        <!-- Category Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Category Information</h3>
            <div class="flex items-center">
                <div class="w-10 h-10 {{ $product->category->type == 'milk' ? 'bg-blue-100' : ($product->category->type == 'vegetable' ? 'bg-green-100' : 'bg-amber-100') }} rounded-lg flex items-center justify-center mr-3">
                    @if($product->category->icon)
                    <i class="{{ $product->category->icon }} {{ $product->category->type == 'milk' ? 'text-blue-600' : ($product->category->type == 'vegetable' ? 'text-green-600' : 'text-amber-600') }}"></i>
                    @else
                    <i class="fas fa-tag {{ $product->category->type == 'milk' ? 'text-blue-600' : ($product->category->type == 'vegetable' ? 'text-green-600' : 'text-amber-600') }}"></i>
                    @endif
                </div>
                <div>
                    <p class="font-medium">{{ $product->category->name }}</p>
                    <p class="text-sm text-gray-600">{{ ucfirst($product->category->type) }} Category</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection