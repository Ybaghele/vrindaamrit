<!-- resources/views/admin/categories/edit.blade.php -->
@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category: ' . $category->name)

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-gray-700 font-medium mb-2">Category Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Type -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Category Type *</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-blue-500 
                        {{ $category->type == 'milk' ? 'border-blue-500 bg-blue-50' : '' }}">
                        <input type="radio" name="type" value="milk" 
                               class="mr-3" {{ $category->type == 'milk' ? 'checked' : '' }}>
                        <div class="flex items-center">
                            <i class="fas fa-wine-bottle text-blue-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-medium">Milk & Dairy</p>
                                <p class="text-sm text-gray-600">Milk, curd, paneer, etc.</p>
                            </div>
                        </div>
                    </label>
                    
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-green-500
                        {{ $category->type == 'vegetable' ? 'border-green-500 bg-green-50' : '' }}">
                        <input type="radio" name="type" value="vegetable"
                               class="mr-3" {{ $category->type == 'vegetable' ? 'checked' : '' }}>
                        <div class="flex items-center">
                            <i class="fas fa-carrot text-green-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-medium">Vegetables</p>
                                <p class="text-sm text-gray-600">Fresh vegetables</p>
                            </div>
                        </div>
                    </label>
                    
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-amber-500
                        {{ $category->type == 'grain' ? 'border-amber-500 bg-amber-50' : '' }}">
                        <input type="radio" name="type" value="grain"
                               class="mr-3" {{ $category->type == 'grain' ? 'checked' : '' }}>
                        <div class="flex items-center">
                            <i class="fas fa-wheat-alt text-amber-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-medium">Grains</p>
                                <p class="text-sm text-gray-600">Rice, wheat, pulses</p>
                            </div>
                        </div>
                    </label>
                </div>
                @error('type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Icon -->
            <div>
                <label for="icon" class="block text-gray-700 font-medium mb-2">Icon (Font Awesome)</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                       placeholder="fas fa-carrot">
                <p class="text-sm text-gray-600 mt-1">
                    Use Font Awesome class names. Example: fas fa-carrot, fas fa-wine-bottle
                </p>
            </div>
            
            <!-- Description -->
            <div>
                <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('description', $category->description) }}</textarea>
            </div>
            
            <!-- Status -->
            <div class="flex items-center">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                       class="mr-2" {{ $category->is_active ? 'checked' : '' }}>
                <label for="is_active" class="text-gray-700">Active Category</label>
            </div>
            
            <!-- Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t">
                <a href="{{ route('admin.categories.index') }}"
                   class="border border-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-green-700 transition">
                    Update Category
                </button>
            </div>
        </div>
    </form>
</div>
@endsection