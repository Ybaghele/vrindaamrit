<!-- resources/views/admin/products/create.blade.php -->
@extends('layouts.admin')

@section('title', 'Add New Product')
@section('page-title', 'Add New Product')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Basic Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Product Name -->
                <div>
                    <label for="name" class="block text-gray-700 font-medium mb-2">Product Name *</label>
                    <input type="text" id="name" name="name" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="e.g., Fresh Cow Milk">
                    @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Description -->
                <div>
                    <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                              placeholder="Describe your product..."></textarea>
                </div>
                
                <!-- Pricing -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-gray-700 font-medium mb-2">Price (₹) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="0.00">
                    </div>
                    <div>
                        <label for="compare_price" class="block text-gray-700 font-medium mb-2">Compare Price (₹)</label>
                        <input type="number" id="compare_price" name="compare_price" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="Original price for discount">
                    </div>
                </div>
                
                <!-- Inventory -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="stock_quantity" class="block text-gray-700 font-medium mb-2">Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" min="0" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="0">
                    </div>
                    <div>
                        <label for="unit" class="block text-gray-700 font-medium mb-2">Unit *</label>
                        <input type="text" id="unit" name="unit" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="kg, liter, piece">
                    </div>
                    <div>
                        <label for="min_order_qty" class="block text-gray-700 font-medium mb-2">Min Order Qty *</label>
                        <input type="number" id="min_order_qty" name="min_order_qty" step="0.1" min="0.1" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="1" value="1">
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Settings -->
            <div class="space-y-6">
                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-gray-700 font-medium mb-2">Category *</label>
                    <select id="category_id" name="category_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }} ({{ ucfirst($category->type) }})
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Farmer -->
                <div>
                    <label for="farmer_id" class="block text-gray-700 font-medium mb-2">Farmer *</label>
                    <select id="farmer_id" name="farmer_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">Select Farmer</option>
                        @foreach($farmers as $farmer)
                        <option value="{{ $farmer->id }}">
                            {{ $farmer->farm_name ?? $farmer->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-gray-700 font-medium mb-2">Product Image</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                        <input type="file" id="image" name="image" 
                               class="hidden" accept="image/*">
                        <div id="imagePreview" class="mb-4 hidden">
                            <img id="previewImage" class="w-32 h-32 object-cover rounded-lg mx-auto">
                        </div>
                        <label for="image" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                            <p class="text-gray-600">Click to upload image</p>
                            <p class="text-gray-500 text-sm">PNG, JPG up to 2MB</p>
                        </label>
                    </div>
                    @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Settings -->
                <div class="space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" id="is_daily" name="is_daily" value="1" class="mr-2">
                        <label for="is_daily" class="text-gray-700">Available for Daily Delivery</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="is_weekly" name="is_weekly" value="1" class="mr-2">
                        <label for="is_weekly" class="text-gray-700">Available for Weekly Subscription</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" class="mr-2">
                        <label for="is_featured" class="text-gray-700">Featured Product</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" value="1" checked class="mr-2">
                        <label for="is_active" class="text-gray-700">Active Product</label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex justify-end space-x-4 pt-6 border-t mt-8">
            <a href="{{ route('admin.products.index') }}"
               class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit"
                    class="bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700 transition">
                Create Product
            </button>
        </div>
    </form>
</div>

<script>
// Image preview
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endsection