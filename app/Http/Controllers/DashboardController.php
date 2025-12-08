<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->isFarmer()) {
            return redirect()->route('farmer.dashboard');
        }
        
        return redirect()->route('customer.dashboard');
    }
    
    public function customer()
    {
        return view('dashboard.customer');
    }
    
    public function farmer()
    {
        return view('dashboard.farmer');
    }
    
    public function orders()
    {
        return view('customer.orders');
    }
    
    public function subscription()
    {
        return view('customer.subscription');
    }

    public function products()
    {
        return view('customer.products');
    }
}