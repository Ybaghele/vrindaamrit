<!-- resources/views/products/category.blade.php -->
@extends('layouts.app')

@section('title', $category->name . ' - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Category Header -->
    <div class="mb-8">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 {{ $category->type == 'milk' ? 'bg-blue-100' : ($category->type == 'vegetable' ? 'bg-green-100' : 'bg-amber-100') }} rounded-lg flex items-center justify-center mr-4">
                <i class="{{ $category->icon }} text-xl {{ $category->type == 'milk' ? 'text-blue-600' : ($category->type == 'vegetable' ? 'text-green-600' : 'text-amber-600') }}"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $category->name }}</h1>
                <p class="text-gray-600">{{ $category->description }}</p>
            </div>
        </div>
        
        <!-- Back link -->
        <a href="{{ route('products.type', $category->type) }}" 
           class="inline-flex items-center text-green-600 hover:text-green-800">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to {{ ucfirst($category->type) }}s
        </a>
    </div>

    <!-- Products Grid -->
    @if($products->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <a href="{{ route('products.show', $product->slug) }}">
                <img src="{{ $product->image_url }}" 
                     alt="{{ $product->name }}"
                     class="w-full h-48 object-cover">
            </a>
            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">
                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-green-600">
                        {{ $product->name }}
                    </a>
                </h3>
                <div class="flex items-center text-sm text-gray-600 mb-3">
                    <i class="fas fa-user-circle mr-2"></i>
                    {{ $product->farmer->farm_name ?? $product->farmer->name }}
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-800">
                        ₹{{ number_format($product->price, 2) }}
                    </span>
                    <a href="{{ route('products.show', $product->slug) }}" 
                       class="bg-green-100 text-green-600 px-3 py-1 rounded-lg text-sm hover:bg-green-200">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
    @else
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="{{ $category->icon }} text-gray-400 text-3xl"></i>
        </div>
        <h2 class="text-2xl font-semibold text-gray-600 mb-4">No products found</h2>
        <p class="text-gray-500 mb-8">Check back soon for fresh {{ strtolower($category->name) }}!</p>
        <a href="{{ route('products.index') }}" 
           class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Browse All Products
        </a>
    </div>
    @endif
</div>
@endsection