<!-- resources/views/farmer/products/index.blade.php -->
@extends('layouts.farmer')

@section('title', 'My Products')
@section('page-title', 'My Products')
@section('page-description', 'Manage your farm products')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">My Products</h2>
            <p class="text-gray-600">Manage your farm products for sale</p>
        </div>
        <a href="{{ route('farmer.products.create') }}" 
           class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Add Product
        </a>
    </div>
    
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-gray-600 text-sm">Total Products</p>
            <p class="text-xl font-bold">{{ $products->total() }}</p>
        </div>
        <div class="bg-green-50 rounded-lg p-4">
            <p class="text-gray-600 text-sm">Active Products</p>
            <p class="text-xl font-bold text-green-600">{{ $products->where('is_active', true)->count() }}</p>
        </div>
        <div class="bg-yellow-50 rounded-lg p-4">
            <p class="text-gray-600 text-sm">Low Stock (<10)</p>
            <p class="text-xl font-bold text-yellow-600">{{ $products->where('stock_quantity', '<', 10)->count() }}</p>
        </div>
        <div class="bg-blue-50 rounded-lg p-4">
            <p class="text-gray-600 text-sm">Featured</p>
            <p class="text-xl font-bold text-blue-600">{{ $products->where('is_featured', true)->count() }}</p>
        </div>
    </div>
    
    <!-- Search and Filters -->
    <div class="flex flex-col md:flex-row gap-4 mb-6">
        <div class="flex-1">
            <input type="text" placeholder="Search products..." 
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        <div class="flex space-x-2">
            <select class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <select class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </div>
    
    @if($products->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($products as $product)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded overflow-hidden mr-4">
                                <img src="{{ $product->image_url }}" 
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <div>
                                <a href="{{ route('farmer.products.show', $product->id) }}" 
                                   class="font-medium text-gray-800 hover:text-green-600">
                                    {{ $product->name }}
                                </a>
                                <p class="text-sm text-gray-600">{{ Str::limit($product->description, 30) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-sm">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium">₹{{ number_format($product->price, 2) }}</div>
                        @if($product->compare_price && $product->compare_price > $product->price)
                        <div class="text-sm text-gray-500 line-through">
                            ₹{{ number_format($product->compare_price, 2) }}
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                <div class="h-full rounded-full 
                                    {{ $product->stock_quantity > 20 ? 'bg-green-500' : 
                                       ($product->stock_quantity > 10 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                     style="width: {{ min(100, ($product->stock_quantity / 50) * 100) }}%">
                                </div>
                            </div>
                            <span class="font-medium {{ $product->stock_quantity < 10 ? 'text-red-600' : '' }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-sm 
                            {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        @if($product->is_featured)
                        <span class="ml-2 px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                            Featured
                        </span>
                        @endif
                        @if($product->is_daily)
                        <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                            Daily
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('farmer.products.edit', $product->id) }}" 
                               class="text-blue-600 hover:text-blue-800" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('farmer.products.show', $product->id) }}" 
                               class="text-green-600 hover:text-green-800" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('farmer.products.update-stock', $product->id) }}" 
                                  method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="stock_quantity" value="{{ $product->stock_quantity + 10 }}">
                                <button type="submit" class="text-purple-600 hover:text-purple-800" title="Add Stock">
                                    <i class="fas fa-boxes"></i>
                                </button>
                            </form>
                            <form action="{{ route('farmer.products.destroy', $product->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Delete this product?')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                    <i class="fas fa-trash"></i>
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
        {{ $products->links() }}
    </div>
    @else
    <div class="text-center py-12">
        <i class="fas fa-seedling text-gray-300 text-5xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-600 mb-2">No products yet</h3>
        <p class="text-gray-500 mb-6">Add your first product to start selling on Farm2Home</p>
        <a href="{{ route('farmer.products.create') }}" 
           class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Add Your First Product
        </a>
    </div>
    @endif
</div>

<!-- Quick Tips -->
<div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
    <h3 class="font-semibold text-blue-800 mb-3 flex items-center">
        <i class="fas fa-lightbulb mr-2"></i>Product Tips
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg p-4">
            <h4 class="font-medium text-gray-800 mb-2">Stock Management</h4>
            <p class="text-sm text-gray-600">Keep stock updated to avoid order cancellations</p>
        </div>
        <div class="bg-white rounded-lg p-4">
            <h4 class="font-medium text-gray-800 mb-2">Quality Images</h4>
            <p class="text-sm text-gray-600">Use clear, bright photos of your products</p>
        </div>
        <div class="bg-white rounded-lg p-4">
            <h4 class="font-medium text-gray-800 mb-2">Accurate Descriptions</h4>
            <p class="text-sm text-gray-600">Describe your products honestly and completely</p>
        </div>
    </div>
</div>
@endsection