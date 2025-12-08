<?php
// app/Http/Controllers/Farmer/ProductController.php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $farmer = Auth::user();
        
        $query = Product::where('farmer_id', $farmer->id)
                       ->with('category');
        
        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        // Filter by category
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('is_active', $request->status == 'active');
        }
        
        $products = $query->latest()->paginate(20);
        $categories = Category::all();
        
        return view('farmer.products.index', compact('products', 'categories'));
    }
    
    public function create()
    {
        $categories = Category::all();
        
        return view('farmer.products.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'unit' => 'required|string|max:50',
            'stock_quantity' => 'required|integer|min:0',
            'min_order_qty' => 'required|numeric|min:0.1',
            'max_order_qty' => 'nullable|numeric|min:1',
            'is_daily' => 'boolean',
            'is_weekly' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $data = $request->except('image');
        $data['farmer_id'] = Auth::id();
        $data['is_daily'] = $request->has('is_daily');
        $data['is_weekly'] = $request->has('is_weekly');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = basename($path);
        }
        
        // Generate slug
        $data['slug'] = \Str::slug($data['name']) . '-' . uniqid();
        
        Product::create($data);
        
        return redirect()->route('farmer.products.index')
                       ->with('success', 'Product created successfully.');
    }
    
    public function show(Product $product)
    {
        // Ensure farmer can only see their own product
        if ($product->farmer_id != Auth::id()) {
            abort(403);
        }
        
        $product->load('category', 'orderItems.order');
        
        return view('farmer.products.show', compact('product'));
    }
    
    public function edit(Product $product)
    {
        // Ensure farmer can only edit their own product
        if ($product->farmer_id != Auth::id()) {
            abort(403);
        }
        
        $categories = Category::all();
        
        return view('farmer.products.edit', compact('product', 'categories'));
    }
    
    public function update(Request $request, Product $product)
    {
        // Ensure farmer can only update their own product
        if ($product->farmer_id != Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'unit' => 'required|string|max:50',
            'stock_quantity' => 'required|integer|min:0',
            'min_order_qty' => 'required|numeric|min:0.1',
            'max_order_qty' => 'nullable|numeric|min:1',
            'is_daily' => 'boolean',
            'is_weekly' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $data = $request->except('image');
        $data['is_daily'] = $request->has('is_daily');
        $data['is_weekly'] = $request->has('is_weekly');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::delete('public/products/' . $product->image);
            }
            
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = basename($path);
        }
        
        // Update slug if name changed
        if ($product->name != $data['name']) {
            $data['slug'] = \Str::slug($data['name']) . '-' . uniqid();
        }
        
        $product->update($data);
        
        return redirect()->route('farmer.products.index')
                       ->with('success', 'Product updated successfully.');
    }
    
    public function destroy(Product $product)
    {
        // Ensure farmer can only delete their own product
        if ($product->farmer_id != Auth::id()) {
            abort(403);
        }
        
        // Check if product has orders
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Cannot delete product with existing orders.');
        }
        
        // Delete image
        if ($product->image) {
            Storage::delete('public/products/' . $product->image);
        }
        
        $product->delete();
        
        return redirect()->route('farmer.products.index')
                       ->with('success', 'Product deleted successfully.');
    }
    
    public function updateStock(Request $request, Product $product)
    {
        // Ensure farmer can only update their own product
        if ($product->farmer_id != Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'stock_quantity' => 'required|integer|min:0',
        ]);
        
        $product->update([
            'stock_quantity' => $request->stock_quantity
        ]);
        
        return back()->with('success', 'Stock updated successfully.');
    }
}