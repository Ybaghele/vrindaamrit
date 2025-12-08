<!-- resources/views/orders/index.blade.php -->
@extends('layouts.app')

@section('title', 'My Orders - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">My Orders</h1>
    
    @if($orders->isEmpty())
    <div class="text-center py-16">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-shopping-bag text-gray-400 text-3xl"></i>
        </div>
        <h2 class="text-2xl font-semibold text-gray-600 mb-4">No orders yet</h2>
        <p class="text-gray-500 mb-8">Start shopping to see your orders here</p>
        <a href="{{ route('products.index') }}" 
           class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Browse Products
        </a>
    </div>
    @else
    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($orders as $order)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('orders.show', $order->id) }}" 
                               class="text-green-600 hover:text-green-800 font-medium">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $order->items->count() }} items
                            </div>
                            <div class="text-sm text-gray-500">
                                @foreach($order->items->take(2) as $item)
                                {{ $item->product->name }},
                                @endforeach
                                @if($order->items->count() > 2)
                                +{{ $order->items->count() - 2 }} more
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-semibold">₹{{ number_format($order->total, 2) }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-sm {{ $order->status_badge }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-sm {{ $order->payment_status_badge }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex space-x-2">
                                <a href="{{ route('orders.show', $order->id) }}" 
                                   class="text-green-600 hover:text-green-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('orders.track', $order->id) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Track">
                                    <i class="fas fa-map-marker-alt"></i>
                                </a>
                                @if($order->canBeCancelled())
                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" 
                                      onsubmit="return confirm('Cancel this order?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Cancel">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t">
            {{ $orders->links() }}
        </div>
    </div>
    @endif
</div>
@endsection