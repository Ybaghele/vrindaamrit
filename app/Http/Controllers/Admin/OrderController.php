<?php
// app/Http\Controllers\Admin\OrderController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'address');
        
        // Search
        if ($request->has('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('email', 'like', '%' . $request->search . '%');
                  });
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $orders = $query->latest()->paginate(20);
        
        return view('admin.orders.index', compact('orders'));
    }
    
    public function create()
    {
        // For manual order creation - we'll implement this later
        return redirect()->route('admin.orders.index');
    }
    
    public function store(Request $request)
    {
        // For manual order creation - we'll implement this later
        return redirect()->route('admin.orders.index');
    }
    
    public function show(Order $order)
    {
        $order->load('user', 'address', 'items.product');
        
        return view('admin.orders.show', compact('order'));
    }
    
    public function edit(Order $order)
    {
        $order->load('user', 'address', 'items.product');
        
        return view('admin.orders.edit', compact('order'));
    }
    
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,out_for_delivery,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'payment_method' => 'required|in:cod,online,wallet',
            'delivery_date' => 'required|date',
            'delivery_slot' => 'required|in:morning,evening',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $order->update($request->all());
        
        return redirect()->route('admin.orders.show', $order->id)
                       ->with('success', 'Order updated successfully.');
    }
    
    public function destroy(Order $order)
    {
        // Typically orders shouldn't be deleted, just cancelled
        return back()->with('error', 'Orders cannot be deleted. Use cancellation instead.');
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,out_for_delivery,delivered,cancelled',
        ]);
        
        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);
        
        return back()->with('success', "Order status changed from {$oldStatus} to {$request->status}");
    }
}