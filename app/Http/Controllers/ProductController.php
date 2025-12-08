<?php
// app/Http/Controllers/ProductController.php - UPDATED
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Use safe query with where condition instead of scope
        $query = Product::with('category', 'farmer')
                        ->where('is_active', true);
        
        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Filter by type
        if ($request->has('type')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('type', $request->type);
            });
        }
        
        // Filter by farmer
        if ($request->has('farmer')) {
            $query->where('farmer_id', $request->farmer);
        }
        
        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        $products = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();
        
        return view('products.index', compact('products', 'categories'));
    }
    
    public function show($slug)
    {
        $product = Product::with('category', 'farmer')
                         ->where('slug', $slug)
                         ->where('is_active', true)
                         ->firstOrFail();
        
        $relatedProducts = Product::where('category_id', $product->category_id)
                                 ->where('id', '!=', $product->id)
                                 ->where('is_active', true)
                                 ->limit(4)
                                 ->get();
        
        return view('products.show', compact('product', 'relatedProducts'));
    }
    
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)
                           ->where('is_active', true)
                           ->firstOrFail();
        
        $products = Product::where('category_id', $category->id)
                          ->where('is_active', true)
                          ->paginate(12);
        
        return view('products.category', compact('category', 'products'));
    }
    
    public function byType($type)
    {
        $categories = Category::where('type', $type)
                             ->where('is_active', true)
                             ->get();
        
        $categoryIds = $categories->pluck('id');
        
        $products = Product::whereIn('category_id', $categoryIds)
                          ->where('is_active', true)
                          ->paginate(12);
        
        $typeName = ucfirst($type) . 's';
        
        return view('products.type', compact('products', 'type', 'typeName'));
    }
}