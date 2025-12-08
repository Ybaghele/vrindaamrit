<!-- resources/views/products/type.blade.php -->
@extends('layouts.app')

@section('title', $typeName . ' - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Type Header -->
    <div class="mb-8 text-center">
        @if($type == 'milk')
        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-wine-bottle text-blue-600 text-3xl"></i>
        </div>
        @elseif($type == 'vegetable')
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-carrot text-green-600 text-3xl"></i>
        </div>
        @else
        <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-wheat-alt text-amber-600 text-3xl"></i>
        </div>
        @endif
        
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $typeName }}</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            @if($type == 'milk')
            Fresh milk and dairy products delivered daily. Pure, unadulterated, and full of nutrition.
            @elseif($type == 'vegetable')
            Fresh organic vegetables harvested daily from local farms. Chemical-free and full of flavor.
            @else
            Premium grains, pulses, and flour. Unpolished and naturally processed for maximum nutrition.
            @endif
        </p>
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
                       class="text-green-600 hover:text-green-800">
                        View Details →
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
        <h2 class="text-2xl font-semibold text-gray-600 mb-4">No {{ strtolower($typeName) }} available</h2>
        <p class="text-gray-500 mb-8">We're restocking soon!</p>
        <a href="{{ route('products.index') }}" 
           class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Browse Other Products
        </a>
    </div>
    @endif
</div>
@endsection