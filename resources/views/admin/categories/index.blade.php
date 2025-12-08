<!-- resources/views/admin/categories/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Categories Management')
@section('page-title', 'Categories')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">All Categories</h2>
        <a href="{{ route('admin.categories.create') }}" 
           class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Add Category
        </a>
    </div>
    
    @if($categories->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Products</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($categories as $category)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($category->icon)
                            <i class="{{ $category->icon }} mr-3 
                                {{ $category->type == 'milk' ? 'text-blue-600' : 
                                   ($category->type == 'vegetable' ? 'text-green-600' : 'text-amber-600') }}"></i>
                            @endif
                            <div>
                                <p class="font-medium text-gray-800">{{ $category->name }}</p>
                                @if($category->description)
                                <p class="text-sm text-gray-600">{{ Str::limit($category->description, 50) }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-sm 
                            {{ $category->type == 'milk' ? 'bg-blue-100 text-blue-800' : 
                               ($category->type == 'vegetable' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ ucfirst($category->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-medium">{{ $category->products_count }}</span> products
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 rounded-full text-sm 
                            {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" 
                               class="text-blue-600 hover:text-blue-800" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Delete this category?')"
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
    @else
    <div class="text-center py-12">
        <i class="fas fa-tags text-gray-300 text-5xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-600 mb-2">No categories yet</h3>
        <p class="text-gray-500 mb-6">Create your first category to organize products</p>
        <a href="{{ route('admin.categories.create') }}" 
           class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Create Category
        </a>
    </div>
    @endif
</div>

<!-- Category Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
    <div class="bg-blue-50 rounded-lg p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-wine-bottle text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600">Milk Categories</p>
                <p class="text-2xl font-bold">
                    {{ $categories->where('type', 'milk')->count() }}
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-green-50 rounded-lg p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-carrot text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600">Vegetable Categories</p>
                <p class="text-2xl font-bold">
                    {{ $categories->where('type', 'vegetable')->count() }}
                </p>
            </div>
        </div>
    </div>
    
    <div class="bg-amber-50 rounded-lg p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-wheat-alt text-amber-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600">Grain Categories</p>
                <p class="text-2xl font-bold">
                    {{ $categories->where('type', 'grain')->count() }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection