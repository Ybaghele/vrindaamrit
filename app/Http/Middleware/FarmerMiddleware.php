<?php
// app/Http/Middleware/FarmerMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated and is farmer
        if (!Auth::check() || Auth::user()->user_type !== 'farmer') {
            return redirect('/')->with('error', 'Unauthorized access.');
        }

        return $next($request);
    }
}