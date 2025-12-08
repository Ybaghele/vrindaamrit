<!-- resources/views/admin/orders/edit.blade.php -->
@extends('layouts.admin')

@section('title', 'Edit Order')
@section('page-title', 'Edit Order: ' . $order->order_number)

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Order Status -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Order Status</h3>
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-gray-700 mb-2">Status</label>
                        <select id="status" name="status" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="payment_status" class="block text-gray-700 mb-2">Payment Status</label>
                        <select id="payment_status" name="payment_status" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="payment_method" class="block text-gray-700 mb-2">Payment Method</label>
                        <select id="payment_method" name="payment_method" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="cod" {{ $order->payment_method == 'cod' ? 'selected' : '' }}>Cash on Delivery</option>
                            <option value="online" {{ $order->payment_method == 'online' ? 'selected' : '' }}>Online Payment</option>
                            <option value="wallet" {{ $order->payment_method == 'wallet' ? 'selected' : '' }}>Wallet</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Delivery Information -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Delivery Information</h3>
                <div class="space-y-4">
                    <div>
                        <label for="delivery_date" class="block text-gray-700 mb-2">Delivery Date</label>
                        <input type="date" id="delivery_date" name="delivery_date" 
                               value="{{ $order->delivery_date->format('Y-m-d') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                        <label for="delivery_slot" class="block text-gray-700 mb-2">Delivery Slot</label>
                        <select id="delivery_slot" name="delivery_slot" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="morning" {{ $order->delivery_slot == 'morning' ? 'selected' : '' }}>Morning (6 AM - 10 AM)</option>
                            <option value="evening" {{ $order->delivery_slot == 'evening' ? 'selected' : '' }}>Evening (4 PM - 8 PM)</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="notes" class="block text-gray-700 mb-2">Order Notes</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ $order->notes }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Items (Read-only) -->
        <div class="mt-8">
            <h3 class="font-semibold text-gray-800 mb-4">Order Items</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                        <div class="flex items-center">
                            <img src="{{ $item->product->image_url }}" 
                                 alt="{{ $item->product->name }}"
                                 class="w-12 h-12 rounded-lg object-cover mr-4">
                            <div>
                                <p class="font-medium">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-600">{{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</p>
                            </div>
                        </div>
                        <div class="font-bold">₹{{ number_format($item->total, 2) }}</div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Order Summary -->
                <div class="border-t mt-4 pt-4">
                    <div class="max-w-md ml-auto">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">₹{{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Delivery</span>
                            <span class="font-semibold">
                                @if($order->delivery_charge == 0)
                                FREE
                                @else
                                ₹{{ number_format($order->delivery_charge, 2) }}
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between border-t pt-3 mt-3">
                            <span class="text-lg font-bold">Total</span>
                            <span class="text-lg font-bold">₹{{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex justify-end space-x-4 pt-6 border-t mt-8">
            <a href="{{ route('admin.orders.show', $order->id) }}"
               class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit"
                    class="bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700 transition">
                Update Order
            </button>
        </div>
    </form>
</div>
@endsection