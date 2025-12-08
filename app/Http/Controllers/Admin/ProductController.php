<?php
// app/Http/Controllers/Admin/ProductController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'farmer');
        
        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        // Filter by category
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Filter by farmer
        if ($request->has('farmer')) {
            $query->where('farmer_id', $request->farmer);
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('is_active', $request->status == 'active');
        }
        
        $products = $query->latest()->paginate(20);
        $categories = Category::all();
        $farmers = User::farmers()->get();
        
        return view('admin.products.index', compact('products', 'categories', 'farmers'));
    }
    
    public function create()
    {
        $categories = Category::all();
        $farmers = User::farmers()->get();
        
        return view('admin.products.create', compact('categories', 'farmers'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'farmer_id' => 'required|exists:users,id',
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
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = basename($path);
        }
        
        // Generate slug
        $data['slug'] = \Str::slug($data['name']) . '-' . uniqid();
        
        Product::create($data);
        
        return redirect()->route('admin.products.index')
                       ->with('success', 'Product created successfully.');
    }
    
    public function show(Product $product)
    {
        $product->load('category', 'farmer', 'cartItems.user');
        
        return view('admin.products.show', compact('product'));
    }
    
    public function edit(Product $product)
    {
        $categories = Category::all();
        $farmers = User::farmers()->get();
        
        return view('admin.products.edit', compact('product', 'categories', 'farmers'));
    }
    
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'farmer_id' => 'required|exists:users,id',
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
        
        return redirect()->route('admin.products.index')
                       ->with('success', 'Product updated successfully.');
    }
    
    public function destroy(Product $product)
    {
        // Check if product has orders
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Cannot delete product with existing orders.');
        }
        
        // Delete image
        if ($product->image) {
            Storage::delete('public/products/' . $product->image);
        }
        
        $product->delete();
        
        return redirect()->route('admin.products.index')
                       ->with('success', 'Product deleted successfully.');
    }
    
    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock_quantity' => 'required|integer|min:0',
            'action' => 'required|in:set,increment,decrement',
        ]);
        
        if ($request->action == 'set') {
            $product->stock_quantity = $request->stock_quantity;
        } elseif ($request->action == 'increment') {
            $product->stock_quantity += $request->stock_quantity;
        } else {
            $product->stock_quantity = max(0, $product->stock_quantity - $request->stock_quantity);
        }
        
        $product->save();
        
        return back()->with('success', 'Stock updated successfully.');
    }
    
    public function toggleStatus(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();
        
        $status = $product->is_active ? 'activated' : 'deactivated';
        
        return back()->with('success', "Product {$status} successfully.");
    }
}