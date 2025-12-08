<?php
// app/Http\Controllers\Farmer\OrderController.php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $farmer = Auth::user();
        
        $query = Order::whereHas('items.product', function($query) use ($farmer) {
                    $query->where('farmer_id', $farmer->id);
                })
                ->with(['user', 'items.product' => function($query) use ($farmer) {
                    $query->where('farmer_id', $farmer->id);
                }]);
        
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
        
        return view('farmer.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        $farmer = Auth::user();
        
        // Load only farmer's items
        $order->load(['user', 'address', 'items.product' => function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->id);
        }]);
        
        // Filter items to only show farmer's products
        $order->items = $order->items->filter(function($item) use ($farmer) {
            return $item->product->farmer_id == $farmer->id;
        });
        
        return view('farmer.orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $farmer = Auth::user();
        
        // Check if order has farmer's products
        $hasFarmerProducts = $order->items()
            ->whereHas('product', function($query) use ($farmer) {
                $query->where('farmer_id', $farmer->id);
            })
            ->exists();
        
        if (!$hasFarmerProducts) {
            abort(403);
        }
        
        $request->validate([
            'status' => 'required|in:confirmed,processing,out_for_delivery,delivered',
        ]);
        
        // For farmer, they can only update status to these values
        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);
        
        return back()->with('success', "Order status updated to {$request->status}");
    }
    
    public function deliveredToday()
    {
        $farmer = Auth::user();
        
        $orders = Order::where('delivery_date', today())
                    ->where('status', '!=', 'delivered')
                    ->where('status', '!=', 'cancelled')
                    ->whereHas('items.product', function($query) use ($farmer) {
                        $query->where('farmer_id', $farmer->id);
                    })
                    ->with(['user', 'address', 'items.product' => function($query) use ($farmer) {
                        $query->where('farmer_id', $farmer->id);
                    }])
                    ->get();
        
        return view('farmer.orders.delivered-today', compact('orders'));
    }
}