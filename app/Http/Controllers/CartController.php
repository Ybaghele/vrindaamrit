<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product.category', 'product.farmer')
                            ->where('user_id', Auth::id())
                            ->get();
        
        $subtotal = $cartItems->sum('total');
        $deliveryCharge = $subtotal > 500 ? 0 : 50;
        $total = $subtotal + $deliveryCharge;
        
        return view('cart.index', compact('cartItems', 'subtotal', 'deliveryCharge', 'total'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'delivery_frequency' => 'required|in:once,daily,weekly,monthly',
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        // Check stock
        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock available'
            ], 400);
        }
        
        // Check if already in cart with same frequency
        $existingItem = CartItem::where('user_id', Auth::id())
                               ->where('product_id', $product->id)
                               ->where('delivery_frequency', $request->delivery_frequency)
                               ->first();
        
        if ($existingItem) {
            $existingItem->quantity += $request->quantity;
            $existingItem->save();
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'delivery_frequency' => $request->delivery_frequency,
                'customizations' => $request->milk_type ? ['type' => $request->milk_type] : null,
                'price' => $product->price,
            ]);
        }
        
        $cartCount = CartItem::where('user_id', Auth::id())->count();
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart',
            'cart_count' => $cartCount
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        
        $cartItem = CartItem::where('user_id', Auth::id())
                           ->findOrFail($id);
        
        $product = $cartItem->product;
        
        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock available');
        }
        
        $cartItem->update([
            'quantity' => $request->quantity
        ]);
        
        return back()->with('success', 'Cart updated successfully');
    }
    
    public function destroy($id)
    {
        $cartItem = CartItem::where('user_id', Auth::id())
                           ->findOrFail($id);
        
        $cartItem->delete();
        
        return back()->with('success', 'Item removed from cart');
    }
    
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();
        
        return back()->with('success', 'Cart cleared successfully');
    }
    
    public function count()
    {
        $count = CartItem::where('user_id', Auth::id())->count();
        
        return response()->json(['count' => $count]);
    }
}