<!-- resources/views/checkout/index.blade.php -->
@extends('layouts.app')

@section('title', 'Checkout - Farm2Home')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Checkout</h1>
    
    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Forms -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Delivery Address -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Delivery Address</h2>
                
                <!-- Saved Addresses -->
                @if($addresses->count() > 0)
                <div class="mb-6">
                    <h3 class="font-medium text-gray-700 mb-4">Select Saved Address</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($addresses as $address)
                        <label class="border rounded-lg p-4 cursor-pointer hover:border-green-500">
                            <input type="radio" name="selected_address" 
                                   value="{{ $address->id }}" 
                                   {{ $address->is_default ? 'checked' : '' }}
                                   class="hidden peer">
                            <div class="peer-checked:border-green-500 peer-checked:bg-green-50 border-2 border-transparent rounded-lg p-2">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-semibold">{{ $address->name }}</p>
                                        <p class="text-gray-600">{{ $address->phone }}</p>
                                    </div>
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">
                                        {{ ucfirst($address->type) }}
                                    </span>
                                </div>
                                <p class="text-gray-700 text-sm mb-1">{{ $address->address_line1 }}</p>
                                @if($address->address_line2)
                                <p class="text-gray-700 text-sm mb-1">{{ $address->address_line2 }}</p>
                                @endif
                                <p class="text-gray-700 text-sm">
                                    {{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}
                                </p>
                                @if($address->landmark)
                                <p class="text-gray-500 text-sm mt-1">Near {{ $address->landmark }}</p>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Add New Address Form -->
                <div class="border-t pt-6">
                    <h3 class="font-medium text-gray-700 mb-4">Add New Address</h3>
                    <form id="newAddressForm" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 mb-2">Full Name *</label>
                                <input type="text" name="name" required 
                                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Phone Number *</label>
                                <input type="tel" name="phone" required 
                                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Address Line 1 *</label>
                            <textarea name="address_line1" rows="2" required 
                                      class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Address Line 2</label>
                            <textarea name="address_line2" rows="2" 
                                      class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-gray-700 mb-2">City *</label>
                                <input type="text" name="city" required 
                                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">State *</label>
                                <input type="text" name="state" required 
                                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Pincode *</label>
                                <input type="text" name="pincode" required 
                                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Landmark</label>
                            <input type="text" name="landmark" 
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 mb-2">Address Type</label>
                                <select name="type" class="w-full border rounded-lg px-3 py-2">
                                    <option value="home">Home</option>
                                    <option value="work">Work</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="is_default" id="is_default" value="1" class="mr-2">
                                <label for="is_default" class="text-gray-700">Set as default address</label>
                            </div>
                        </div>
                        
                        <button type="submit" 
                                class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                            Save Address
                        </button>
                    </form>
                </div>
            </div>

            <!-- Delivery Schedule -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Delivery Schedule</h2>
                
                <form id="deliveryForm" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Delivery Date *</label>
                            <input type="date" id="delivery_date" name="delivery_date" 
                                   min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Delivery Slot *</label>
                            <select name="delivery_slot" class="w-full border rounded-lg px-3 py-2" required>
                                <option value="morning">Morning (6 AM - 10 AM)</option>
                                <option value="evening">Evening (4 PM - 8 PM)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2">Delivery Instructions (Optional)</label>
                        <textarea name="notes" rows="3" 
                                  class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                                  placeholder="Any special instructions for delivery..."></textarea>
                    </div>
                </form>
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Payment Method</h2>
                
                <div class="space-y-4">
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-green-500">
                        <input type="radio" name="payment_method" value="cod" checked class="mr-4">
                        <div>
                            <div class="flex items-center">
                                <i class="fas fa-money-bill-wave text-green-600 text-xl mr-3"></i>
                                <span class="font-semibold">Cash on Delivery</span>
                            </div>
                            <p class="text-gray-600 text-sm mt-1">Pay when you receive your order</p>
                        </div>
                    </label>
                    
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-green-500">
                        <input type="radio" name="payment_method" value="online" class="mr-4">
                        <div>
                            <div class="flex items-center">
                                <i class="fas fa-credit-card text-blue-600 text-xl mr-3"></i>
                                <span class="font-semibold">Credit/Debit Card</span>
                            </div>
                            <p class="text-gray-600 text-sm mt-1">Pay securely with your card</p>
                        </div>
                    </label>
                    
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-green-500">
                        <input type="radio" name="payment_method" value="online" class="mr-4">
                        <div>
                            <div class="flex items-center">
                                <i class="fab fa-google-pay text-purple-600 text-xl mr-3"></i>
                                <span class="font-semibold">Google Pay / UPI</span>
                            </div>
                            <p class="text-gray-600 text-sm mt-1">Fast UPI payment</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Right Column: Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Order Summary</h2>
                
                <!-- Cart Items -->
                <div class="mb-6 max-h-64 overflow-y-auto">
                    @foreach($cartItems as $item)
                    <div class="flex items-center border-b py-3">
                        <div class="w-16 h-16 rounded overflow-hidden mr-4 flex-shrink-0">
                            <img src="{{ $item->product->image_url }}" 
                                 alt="{{ $item->product->name }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-800">{{ $item->product->name }}</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>{{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</span>
                                <span class="font-semibold">₹{{ number_format($item->total, 2) }}</span>
                            </div>
                            @if($item->delivery_frequency != 'once')
                            <div class="text-xs text-green-600">
                                {{ ucfirst($item->delivery_frequency) }} delivery
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Price Summary -->
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">₹{{ number_format($subtotal, 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Delivery Charge</span>
                        <span class="font-semibold">
                            @if($deliveryCharge == 0)
                            <span class="text-green-600">FREE</span>
                            @else
                            ₹{{ number_format($deliveryCharge, 2) }}
                            @endif
                        </span>
                    </div>
                    
                    <div class="flex justify-between border-t pt-3">
                        <span class="text-lg font-bold text-gray-800">Total</span>
                        <span class="text-lg font-bold text-gray-800">₹{{ number_format($total, 2) }}</span>
                    </div>
                </div>
                
                <!-- Place Order Button -->
                <form id="placeOrderForm" action="{{ route('checkout.place-order') }}" method="POST">
                    @csrf
                    <input type="hidden" name="address_id" id="selected_address_id" 
                           value="{{ $defaultAddress->id ?? '' }}">
                    <input type="hidden" name="payment_method" id="selected_payment_method" value="cod">
                    <input type="hidden" name="delivery_date" id="selected_delivery_date">
                    <input type="hidden" name="delivery_slot" id="selected_delivery_slot">
                    <input type="hidden" name="notes" id="selected_notes">
                    
                    <button type="submit" 
                            class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition mb-4">
                        Place Order
                    </button>
                </form>
                
                <!-- Security Info -->
                <div class="text-center text-sm text-gray-500">
                    <p class="flex items-center justify-center mb-1">
                        <i class="fas fa-lock mr-2"></i>
                        Secure SSL Encryption
                    </p>
                    <p>Your payment information is secure</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Handle address selection
document.querySelectorAll('input[name="selected_address"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('selected_address_id').value = this.value;
    });
});

// Set initial address
document.getElementById('selected_address_id').value = 
    document.querySelector('input[name="selected_address"]:checked')?.value || '';

// Handle payment method selection
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('selected_payment_method').value = this.value;
    });
});

// Set initial payment method
document.getElementById('selected_payment_method').value = 
    document.querySelector('input[name="payment_method"]:checked')?.value;

// Set delivery details
document.getElementById('delivery_date').addEventListener('change', function() {
    document.getElementById('selected_delivery_date').value = this.value;
});

document.querySelector('select[name="delivery_slot"]').addEventListener('change', function() {
    document.getElementById('selected_delivery_slot').value = this.value;
});

document.querySelector('textarea[name="notes"]').addEventListener('input', function() {
    document.getElementById('selected_notes').value = this.value;
});

// Set initial delivery values
document.getElementById('selected_delivery_date').value = 
    document.getElementById('delivery_date').value;
document.getElementById('selected_delivery_slot').value = 
    document.querySelector('select[name="delivery_slot"]').value;
document.getElementById('selected_notes').value = 
    document.querySelector('textarea[name="notes"]').value;

// Add new address form
document.getElementById('newAddressForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("checkout.store-address") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Address saved successfully!');
            location.reload(); // Reload to show new address
        } else {
            alert('Error saving address');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving address');
    });
});

// Place order form validation
document.getElementById('placeOrderForm').addEventListener('submit', function(e) {
    const addressId = document.getElementById('selected_address_id').value;
    
    if (!addressId) {
        e.preventDefault();
        alert('Please select or add a delivery address');
        return false;
    }
    
    // Show loading
    const button = this.querySelector('button[type="submit"]');
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Placing Order...';
    button.disabled = true;
});
</script>
@endsection