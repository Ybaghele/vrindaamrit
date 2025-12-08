<?php
// app/Http/Controllers/CheckoutController.php
namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
                            ->where('user_id', Auth::id())
                            ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        // Check stock before checkout
        foreach ($cartItems as $item) {
            if ($item->product->stock_quantity < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', "{$item->product->name} has only {$item->product->stock_quantity} units left");
            }
        }
        
        $addresses = Address::where('user_id', Auth::id())->get();
        $defaultAddress = $addresses->where('is_default', true)->first();
        
        $subtotal = $cartItems->sum('total');
        $deliveryCharge = $subtotal > 500 ? 0 : 50;
        $total = $subtotal + $deliveryCharge;
        
        return view('checkout.index', compact(
            'cartItems', 'addresses', 'defaultAddress',
            'subtotal', 'deliveryCharge', 'total'
        ));
    }
    
    public function storeAddress(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address_line1' => 'required|string|max:500',
            'address_line2' => 'nullable|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'landmark' => 'nullable|string|max:255',
            'type' => 'required|in:home,work,other',
            'is_default' => 'boolean',
        ]);
        
        // If this is set as default, remove default from others
        if ($request->is_default) {
            Address::where('user_id', Auth::id())->update(['is_default' => false]);
        }
        
        $address = Address::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'landmark' => $request->landmark,
            'type' => $request->type,
            'is_default' => $request->is_default ?? false,
        ]);
        
        return response()->json([
            'success' => true,
            'address' => $address,
            'message' => 'Address saved successfully'
        ]);
    }
    
    public function placeOrder(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:cod,online,wallet',
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_slot' => 'required|in:morning,evening',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Verify address belongs to user
        $address = Address::where('id', $request->address_id)
                         ->where('user_id', Auth::id())
                         ->firstOrFail();
        
        $cartItems = CartItem::with('product')
                            ->where('user_id', Auth::id())
                            ->get();
        
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty');
        }
        
        // Start transaction
        DB::beginTransaction();
        
        try {
            // Calculate totals
            $subtotal = $cartItems->sum('total');
            $deliveryCharge = $subtotal > 500 ? 0 : 50;
            $total = $subtotal + $deliveryCharge;
            
            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'address_id' => $address->id,
                'subtotal' => $subtotal,
                'delivery_charge' => $deliveryCharge,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method == 'cod' ? 'pending' : 'pending',
                'delivery_date' => $request->delivery_date,
                'delivery_slot' => $request->delivery_slot,
                'notes' => $request->notes,
            ]);
            
            // Create order items and update stock
            foreach ($cartItems as $cartItem) {
                // Create order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total' => $cartItem->total,
                    'delivery_frequency' => $cartItem->delivery_frequency,
                    'customizations' => $cartItem->customizations,
                ]);
                
                // Update product stock
                $product = $cartItem->product;
                $product->stock_quantity -= $cartItem->quantity;
                $product->save();
            }
            
            // Clear cart
            CartItem::where('user_id', Auth::id())->delete();
            
            DB::commit();
            
            return redirect()->route('orders.show', $order->id)
                           ->with('success', 'Order placed successfully!');
            
        } catch (\Exception $e) {
            DB::rollback();
            
            return back()->with('error', 'Failed to place order: ' . $e->getMessage());
        }
    }
    
    public function paymentSuccess($orderId)
    {
        $order = Order::where('user_id', Auth::id())
                     ->findOrFail($orderId);
        
        // Update payment status (in real app, verify with payment gateway)
        $order->update(['payment_status' => 'paid']);
        
        return view('checkout.success', compact('order'));
    }
    
    public function paymentFailed($orderId)
    {
        $order = Order::where('user_id', Auth::id())
                     ->findOrFail($orderId);
        
        return view('checkout.failed', compact('order'));
    }
}