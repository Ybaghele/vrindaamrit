<!-- resources/views/admin/products/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Products Management')
@section('page-title', 'Products')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">All Products</h2>
        <a href="{{ route('admin.products.create') }}" 
           class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Add Product
        </a>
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
                                <a href="{{ route('admin.products.show', $product->id) }}" 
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
        <i class="fas fa-box text-gray-300 text-5xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-600 mb-2">No products yet</h3>
        <p class="text-gray-500 mb-6">Add your first product to start selling</p>
        <a href="{{ route('admin.products.create') }}" 
           class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Add Product
        </a>
    </div>
    @endif
</div>
@endsection