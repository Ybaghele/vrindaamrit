<!-- resources/views/admin/products/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Products Management')
@section('page-title', 'Products')
@section('page-description', 'Manage your product catalog')

@section('content')
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-6">
        <!-- Search and Filters -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div class="w-full md:w-auto mb-4 md:mb-0">
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Search products..." 
                           class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    <button class="absolute right-3 top-2 text-gray-400">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <!-- Category Filter -->
                <select id="categoryFilter" class="border rounded-lg px-3 py-2">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                
                <!-- Status Filter -->
                <select id="statusFilter" class="border rounded-lg px-3 py-2">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                
                <!-- Add Product Button -->
                <a href="{{ route('admin.products.create') }}" 
                   class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                    <i class="fas fa-plus mr-2"></i>Add Product
                </a>
            </div>
        </div>
        
        <!-- Products Table -->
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
                                    <a href="{{ route('admin.products.show', $product->id) }}" 
                                       class="font-medium text-gray-800 hover:text-green-600">
                                        {{ $product->name }}
                                    </a>
                                    <p class="text-sm text-gray-600">{{ Str::limit($product->description, 50) }}</p>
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
                            @if($product->has_discount)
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
                                <span class="font-medium">{{ $product->stock_quantity }}</span>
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
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.products.show', $product->id) }}" 
                                   class="text-green-600 hover:text-green-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Delete this product?')"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.products.toggle-status', $product->id) }}" 
                                      method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="text-gray-600 hover:text-gray-800" 
                                            title="{{ $product->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="fas fa-power-off"></i>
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
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Low Stock Alert</h3>
        <div class="space-y-3">
            @foreach($products->where('stock_quantity', '<', 10)->take(3) as $product)
            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div>
                    <p class="font-medium">{{ $product->name }}</p>
                    <p class="text-sm text-red-600">Only {{ $product->stock_quantity }} left</p>
                </div>
                <a href="{{ route('admin.products.edit', $product->id) }}" 
                   class="text-red-600 hover:text-red-800">
                    <i class="fas fa-edit"></i>
                </a>
            </div>
            @endforeach
            @if($products->where('stock_quantity', '<', 10)->count() > 3)
            <a href="{{ route('admin.products.index', ['status' => 'active']) }}" 
               class="text-center block text-green-600 hover:text-green-800 font-medium">
                View all {{ $products->where('stock_quantity', '<', 10)->count() }} products
            </a>
            @endif
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Featured Products</h3>
        <div class="space-y-3">
            @foreach($products->where('is_featured', true)->take(3) as $product)
            <div class="flex items-center">
                <img src="{{ $product->image_url }}" 
                     alt="{{ $product->name }}"
                     class="w-12 h-12 rounded-lg object-cover mr-3">
                <div>
                    <p class="font-medium">{{ $product->name }}</p>
                    <p class="text-sm text-gray-600">₹{{ number_format($product->price, 2) }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Product Categories</h3>
        <div class="space-y-2">
            @foreach($categories as $category)
            <div class="flex justify-between items-center">
                <span class="text-gray-700">{{ $category->name }}</span>
                <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-sm">
                    {{ $category->products->count() }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection