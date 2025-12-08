<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;

// Public routes
Route::get('/', function () {
    return view('home');
});

// Authentication routes (provided by Breeze)
require __DIR__.'/auth.php';

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/category/{slug}', [ProductController::class, 'byCategory'])->name('products.category');
Route::get('/type/{type}', [ProductController::class, 'byType'])->name('products.type');

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard based on user type
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Customer routes
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'customer'])->name('dashboard');
        Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
        Route::get('/subscription', [DashboardController::class, 'subscription'])->name('subscription');
    });
    
    // Farmer routes
    Route::prefix('farmer')->name('farmer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'farmer'])->name('dashboard');
        Route::get('/products', [DashboardController::class, 'products'])->name('products');
        Route::get('/orders', [DashboardController::class, 'farmerOrders'])->name('orders');
    });
    
    // Common routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/address', [CheckoutController::class, 'storeAddress'])->name('checkout.store-address');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'paymentSuccess'])->name('checkout.success');
    Route::get('/checkout/failed/{order}', [CheckoutController::class, 'paymentFailed'])->name('checkout.failed');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/track', [OrderController::class, 'track'])->name('orders.track');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::delete('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});


// // ============ ADMIN ROUTES ============
// Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
//     // Simple admin check - for now just check if email contains admin
//     // You'll replace this with proper role check later
    
//     // Dashboard
//     Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
//     // Products
//     Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
//     Route::get('/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
//     Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
//     Route::get('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'show'])->name('products.show');
//     Route::get('/products/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
//     Route::put('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
//     Route::delete('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');
    
//     // Orders
//     Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
//     Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
//     Route::get('/orders/{order}/edit', [App\Http\Controllers\Admin\OrderController::class, 'edit'])->name('orders.edit');
//     Route::put('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'update'])->name('orders.update');
//     Route::post('/orders/{order}/update-status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
// });
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Products
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::post('/products/{product}/stock', [App\Http\Controllers\Admin\ProductController::class, 'updateStock'])->name('products.stock.update');
    Route::post('/products/{product}/toggle-status', [App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    
    // Categories
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    
    // Orders
    Route::resource('orders', App\Http\Controllers\Admin\OrderController::class);
    Route::post('/orders/{order}/update-status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/update-payment', [App\Http\Controllers\Admin\OrderController::class, 'updatePayment'])->name('orders.update-payment');
    
    // Customers
    Route::get('/customers', [App\Http\Controllers\Admin\UserController::class, 'customers'])->name('customers.index');
    Route::get('/customers/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('customers.show');
    Route::put('/customers/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('customers.update');
    
    // Farmers
    Route::get('/farmers', [App\Http\Controllers\Admin\UserController::class, 'farmers'])->name('farmers.index');
    Route::get('/farmers/{user}', [App\Http\Controllers\Admin\UserController::class, 'showFarmer'])->name('farmers.show');
    Route::put('/farmers/{user}', [App\Http\Controllers\Admin\UserController::class, 'updateFarmer'])->name('farmers.update');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports');
    
    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings');
    Route::put('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    
    // Profile
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
});

// ============ FARMER ROUTES ============
Route::prefix('farmer')->name('farmer.')->middleware(['auth', 'farmer'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Farmer\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/earnings', [App\Http\Controllers\Farmer\DashboardController::class, 'earnings'])->name('dashboard.earnings');
    
    // Products
    Route::resource('products', App\Http\Controllers\Farmer\ProductController::class);
    Route::post('/products/{product}/update-stock', [App\Http\Controllers\Farmer\ProductController::class, 'updateStock'])->name('products.update-stock');
    
    // Orders
    Route::get('/orders', [App\Http\Controllers\Farmer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [App\Http\Controllers\Farmer\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/update-status', [App\Http\Controllers\Farmer\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/orders/delivered-today', [App\Http\Controllers\Farmer\OrderController::class, 'deliveredToday'])->name('orders.delivered-today');
    
    // Profile
    Route::get('/profile', [App\Http\Controllers\Farmer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\Farmer\ProfileController::class, 'update'])->name('profile.update');
});