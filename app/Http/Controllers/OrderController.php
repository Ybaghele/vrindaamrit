<?php
// app/Http\Controllers\OrderController.php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('address', 'items.product')
                      ->where('user_id', Auth::id())
                      ->latest()
                      ->paginate(10);
        
        return view('orders.index', compact('orders'));
    }
    
    public function show($id)
    {
        $order = Order::with('address', 'items.product', 'user')
                     ->where('user_id', Auth::id())
                     ->findOrFail($id);
        
        return view('orders.show', compact('order'));
    }
    
    public function track($id)
    {
        $order = Order::with('items.product')
                     ->where('user_id', Auth::id())
                     ->findOrFail($id);
        
        return view('orders.track', compact('order'));
    }
    
    public function cancel($id)
    {
        $order = Order::where('user_id', Auth::id())
                     ->findOrFail($id);
        
        if (!$order->canBeCancelled()) {
            return back()->with('error', 'Order cannot be cancelled at this stage');
        }
        
        $order->update([
            'status' => 'cancelled',
            'notes' => $order->notes . "\nCancelled by user on " . now()->format('Y-m-d H:i:s')
        ]);
        
        // Restore stock (optional)
        foreach ($order->items as $item) {
            $product = $item->product;
            $product->stock_quantity += $item->quantity;
            $product->save();
        }
        
        return back()->with('success', 'Order cancelled successfully');
    }
    
    public function invoice($id)
    {
        $order = Order::with('address', 'items.product', 'user')
                     ->where('user_id', Auth::id())
                     ->findOrFail($id);
        
        return view('orders.invoice', compact('order'));
    }
}