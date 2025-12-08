<?php
// app/Http/Controllers/Farmer/DashboardController.php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $farmer = Auth::user();
        
        $stats = [
            'total_products' => Product::where('farmer_id', $farmer->id)->count(),
            'active_products' => Product::where('farmer_id', $farmer->id)->where('is_active', true)->count(),
            'total_orders' => Order::whereHas('items.product', function($query) use ($farmer) {
                $query->where('farmer_id', $farmer->id);
            })->count(),
            'pending_orders' => Order::where('status', 'pending')
                ->whereHas('items.product', function($query) use ($farmer) {
                    $query->where('farmer_id', $farmer->id);
                })->count(),
            'today_orders' => Order::whereDate('created_at', today())
                ->whereHas('items.product', function($query) use ($farmer) {
                    $query->where('farmer_id', $farmer->id);
                })->count(),
            'total_earnings' => Order::where('payment_status', 'paid')
                ->whereHas('items.product', function($query) use ($farmer) {
                    $query->where('farmer_id', $farmer->id);
                })->sum('total') ?? 0,
            'monthly_earnings' => Order::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->whereHas('items.product', function($query) use ($farmer) {
                    $query->where('farmer_id', $farmer->id);
                })->sum('total') ?? 0,
        ];

        // Recent orders for farmer's products
        $recentOrders = Order::with(['items.product' => function($query) use ($farmer) {
                        $query->where('farmer_id', $farmer->id);
                    }])
                    ->whereHas('items.product', function($query) use ($farmer) {
                        $query->where('farmer_id', $farmer->id);
                    })
                    ->latest()
                    ->take(10)
                    ->get();

        // Farmer's top selling products
        $topProducts = Product::where('farmer_id', $farmer->id)
                        ->withCount(['orderItems as total_sold' => function($query) {
                            $query->select(DB::raw('SUM(quantity)'));
                        }])
                        ->withSum('orderItems', 'total')
                        ->orderBy('total_sold', 'desc')
                        ->take(5)
                        ->get();

        // Low stock products
        $lowStockProducts = Product::where('farmer_id', $farmer->id)
                              ->where('stock_quantity', '<', 10)
                              ->take(5)
                              ->get();

        return view('farmer.dashboard.index', compact(
            'stats', 'recentOrders', 'topProducts', 'lowStockProducts', 'farmer'
        ));
    }
    
    public function earnings()
    {
        $farmer = Auth::user();
        
        // Monthly earnings
        $monthlyEarnings = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total) as earnings'),
                DB::raw('COUNT(*) as orders')
            )
            ->where('payment_status', 'paid')
            ->whereHas('items.product', function($query) use ($farmer) {
                $query->where('farmer_id', $farmer->id);
            })
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();
        
        // Product-wise earnings
        $productEarnings = Product::where('farmer_id', $farmer->id)
                            ->withSum('orderItems', 'total')
                            ->withCount('orderItems')
                            ->having('order_items_sum_total', '>', 0)
                            ->orderBy('order_items_sum_total', 'desc')
                            ->get();
        
        return view('farmer.dashboard.earnings', compact('monthlyEarnings', 'productEarnings'));
    }
}