<!-- resources/views/admin/products/show.blade.php -->
@extends('layouts.admin')

@section('title', 'Product Details')
@section('page-title', 'Product: ' . $product->name)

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
                    <a href="{{ route('admin.products.edit', $product->id) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Delete this product?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition">
                            <i class="fas fa-trash mr-2"></i>Delete
                        </button>
                    </form>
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
                    <h4 class="font-semibold text-gray-700 mb-3">Pricing</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Price:</span>
                            <span class="font-bold text-green-600">₹{{ number_format($product->price, 2) }}</span>
                        </div>
                        @if($product->has_discount)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Compare Price:</span>
                            <span class="text-gray-500 line-through">₹{{ number_format($product->compare_price, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Discount:</span>
                            <span class="font-bold text-red-600">{{ $product->discount_percentage }}% OFF</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Unit:</span>
                            <span class="font-medium">{{ $product->unit }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-700 mb-3">Inventory</h4>
                    <div class="space-y-2">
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
                        <div class="flex justify-between">
                            <span class="text-gray-600">Max Order:</span>
                            <span class="font-medium">{{ $product->max_order_qty ?? 'No limit' }} {{ $product->unit }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Farmer Info -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-700 mb-3">Farmer Information</h4>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-tractor text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-medium">{{ $product->farmer->farm_name ?? $product->farmer->name }}</p>
                        <p class="text-gray-600 text-sm">{{ $product->farmer->email }}</p>
                        <p class="text-gray-600 text-sm">{{ $product->farmer->phone }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar - Quick Actions & Stats -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.products.edit', $product->id) }}" 
                   class="flex items-center p-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-edit mr-3"></i>
                    <span>Edit Product</span>
                </a>
                <a href="{{ route('admin.products.index') }}" 
                   class="flex items-center p-3 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    <i class="fas fa-list mr-3"></i>
                    <span>All Products</span>
                </a>
                <a href="{{ route('admin.products.create') }}" 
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
        
        <!-- Product Stats -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Product Stats</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Created:</span>
                    <span class="font-medium">{{ $product->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Last Updated:</span>
                    <span class="font-medium">{{ $product->updated_at->format('M d, Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Category:</span>
                    <span class="font-medium">{{ $product->category->name }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Type:</span>
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-sm">
                        {{ ucfirst($product->category->type) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection