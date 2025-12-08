<!-- resources/views/farmer/dashboard/earnings.blade.php -->
@extends('layouts.farmer')

@section('title', 'My Earnings')
@section('page-title', 'Earnings Report')
@section('page-description', 'Track your earnings and sales')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <!-- Earnings Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-green-50 rounded-lg p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-rupee-sign text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600">Total Earnings</p>
                    @php
                        $totalEarnings = $productEarnings->sum('order_items_sum_total');
                    @endphp
                    <p class="text-2xl font-bold">₹{{ number_format($totalEarnings, 2) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-lg p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600">Total Orders</p>
                    <p class="text-2xl font-bold">{{ $productEarnings->sum('order_items_count') }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-purple-50 rounded-lg p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-box text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600">Products Sold</p>
                    <p class="text-2xl font-bold">{{ $productEarnings->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Earnings Chart -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800">Monthly Earnings</h3>
        </div>
        <div class="p-6">
            @if($monthlyEarnings->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Month</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Orders</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Earnings</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($monthlyEarnings as $earning)
                        @php
                            $monthName = DateTime::createFromFormat('!m', $earning->month)->format('F');
                        @endphp
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $monthName }} {{ $earning->year }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $earning->orders }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-green-600">
                                    ₹{{ number_format($earning->earnings, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($earning->earnings > 0)
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                    Paid
                                </span>
                                @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">
                                    No Sales
                                </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-chart-line text-gray-300 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-600 mb-2">No earnings data yet</h3>
                <p class="text-gray-500">Start selling products to see earnings here</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Product-wise Earnings -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800">Product-wise Earnings</h3>
        </div>
        <div class="p-6">
            @if($productEarnings->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Units Sold</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Earnings</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($productEarnings as $product)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded overflow-hidden mr-4">
                                        <img src="{{ $product->image_url }}" 
                                             alt="{{ $product->name }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $product->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $product->category->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                ₹{{ number_format($product->price, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-medium">{{ $product->order_items_count ?? 0 }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-green-600">
                                    ₹{{ number_format($product->order_items_sum_total ?? 0, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-sm 
                                    {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-box text-gray-300 text-5xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-600 mb-2">No product sales yet</h3>
                <p class="text-gray-500">Products will appear here when they are sold</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Payment Info -->
    <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-6">
        <h3 class="font-semibold text-yellow-800 mb-3">
            <i class="fas fa-info-circle mr-2"></i>Payment Information
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-700 mb-2">
                    <strong>Payment Schedule:</strong> Payments are processed on the 5th of every month
                </p>
                <p class="text-gray-700 mb-2">
                    <strong>Payment Method:</strong> Bank Transfer / UPI
                </p>
                <p class="text-gray-700">
                    <strong>Minimum Payout:</strong> ₹1000
                </p>
            </div>
            <div>
                <p class="text-gray-700 mb-2">
                    <strong>Next Payout Date:</strong> {{ now()->addMonth()->startOfMonth()->addDays(4)->format('F d, Y') }}
                </p>
                <p class="text-gray-700">
                    <strong>Contact Support:</strong> payments@farm2home.com
                </p>
            </div>
        </div>
    </div>
</div>
@endsection