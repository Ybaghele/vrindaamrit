<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Farm2Home - Fresh Farm Products Delivered Daily')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-green-50 to-emerald-50 py-16 md:py-24">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <!-- Hero Text -->
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                        Fresh Farm Products
                        <span class="text-green-600 block">Delivered to Your Doorstep</span>
                    </h1>
                    <p class="text-gray-600 text-lg mb-8">
                        Get daily delivery of fresh milk, organic vegetables, and premium grains directly from local farmers. No preservatives, no middlemen.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#subscription" 
                           class="bg-green-600 text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-green-700 transition duration-300 text-center">
                            Start Subscription
                        </a>
                        <a href="#products" 
                           class="border-2 border-green-600 text-green-600 px-8 py-3 rounded-lg text-lg font-semibold hover:bg-green-50 transition duration-300 text-center">
                            Browse Products
                        </a>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative">
                    <div class="bg-green-100 rounded-full w-full h-96 flex items-center justify-center">
                        <div class="grid grid-cols-2 gap-4 p-8">
                            <div class="bg-white p-4 rounded-xl shadow-lg">
                                <i class="fas fa-wine-bottle text-4xl text-green-600 mb-2"></i>
                                <h3 class="font-semibold">Fresh Milk</h3>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-lg">
                                <i class="fas fa-carrot text-4xl text-orange-500 mb-2"></i>
                                <h3 class="font-semibold">Vegetables</h3>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-lg">
                                <i class="fas fa-wheat-alt text-4xl text-yellow-600 mb-2"></i>
                                <h3 class="font-semibold">Grains</h3>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-lg">
                                <i class="fas fa-truck text-4xl text-blue-600 mb-2"></i>
                                <h3 class="font-semibold">Daily Delivery</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Fresh Products</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Direct from farm to your kitchen. Choose from our three main categories.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Milk Card -->
                <div class="bg-gradient-to-br from-blue-50 to-white rounded-xl p-8 shadow-lg border border-blue-100">
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-full mb-4">
                            <i class="fas fa-wine-bottle text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Milk & Dairy</h3>
                        <p class="text-gray-600">Fresh cow/buffalo milk, curd, paneer, ghee delivered daily before 7 AM.</p>
                    </div>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>100% Pure, No adulteration</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Morning 6-7 AM delivery</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Boiled/Pasteurized options</span>
                        </li>
                    </ul>
                    <a href="#milk" class="block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        View Milk Plans
                    </a>
                </div>

                <!-- Vegetables Card -->
                <div class="bg-gradient-to-br from-green-50 to-white rounded-xl p-8 shadow-lg border border-green-100">
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
                            <i class="fas fa-carrot text-3xl text-green-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Fresh Vegetables</h3>
                        <p class="text-gray-600">Seasonal vegetables harvested daily from local organic farms.</p>
                    </div>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Chemical-free, organic</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Daily fresh stock</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Customizable veggie box</span>
                        </li>
                    </ul>
                    <a href="#vegetables" class="block text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        View Vegetable Plans
                    </a>
                </div>

                <!-- Grains Card -->
                <div class="bg-gradient-to-br from-amber-50 to-white rounded-xl p-8 shadow-lg border border-amber-100">
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-amber-100 rounded-full mb-4">
                            <i class="fas fa-wheat-alt text-3xl text-amber-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Quality Grains</h3>
                        <p class="text-gray-600">Premium grains, pulses, and flour directly from farmers.</p>
                    </div>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Unpolished, natural grains</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Monthly subscription</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Custom grinding available</span>
                        </li>
                    </ul>
                    <a href="#grains" class="block text-center bg-amber-600 text-white py-3 rounded-lg font-semibold hover:bg-amber-700 transition">
                        View Grain Plans
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">How It Works</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Simple steps to get fresh farm products daily</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-user-plus text-2xl text-green-600"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold">
                            1
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Sign Up</h3>
                    <p class="text-gray-600">Create your account in 2 minutes</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-clipboard-list text-2xl text-blue-600"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">
                            2
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Choose Products</h3>
                    <p class="text-gray-600">Select milk, veggies, grains you need</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-calendar-alt text-2xl text-purple-600"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-10 h-10 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold">
                            3
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Set Schedule</h3>
                    <p class="text-gray-600">Choose delivery days & time</p>
                </div>

                <!-- Step 4 -->
                <div class="text-center">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-truck text-2xl text-red-600"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold">
                            4
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Enjoy Delivery</h3>
                    <p class="text-gray-600">Fresh products at your doorstep</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Subscription Plans -->
    <section id="subscription" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Subscription Plans</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Choose a plan that fits your family's needs</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Basic Plan -->
                <div class="border-2 border-gray-200 rounded-xl p-8 hover:border-green-500 transition duration-300">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Basic</h3>
                        <div class="text-4xl font-bold text-gray-800 mb-2">₹999<span class="text-lg text-gray-600">/month</span></div>
                        <p class="text-gray-600">For small families</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>500ml Milk Daily</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>3 Vegetables Weekly</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>2 Grains Monthly</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-times text-gray-400 mr-3"></i>
                            <span class="text-gray-400">Premium Support</span>
                        </li>
                    </ul>
                    <button class="w-full bg-gray-100 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
                        Choose Basic
                    </button>
                </div>

                <!-- Popular Plan -->
                <div class="border-2 border-green-500 rounded-xl p-8 bg-gradient-to-b from-green-50 to-white relative">
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                        <span class="bg-green-500 text-white px-4 py-1 rounded-full text-sm font-semibold">MOST POPULAR</span>
                    </div>
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Family</h3>
                        <div class="text-4xl font-bold text-gray-800 mb-2">₹1,999<span class="text-lg text-gray-600">/month</span></div>
                        <p class="text-gray-600">Perfect for 3-4 members</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>1L Milk Daily</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>5 Vegetables Weekly</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>4 Grains Monthly</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Priority Delivery</span>
                        </li>
                    </ul>
                    <button class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        Choose Family
                    </button>
                </div>

                <!-- Premium Plan -->
                <div class="border-2 border-gray-200 rounded-xl p-8 hover:border-purple-500 transition duration-300">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Premium</h3>
                        <div class="text-4xl font-bold text-gray-800 mb-2">₹3,499<span class="text-lg text-gray-600">/month</span></div>
                        <p class="text-gray-600">For large families</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>2L Milk Daily</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>7 Vegetables Weekly</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>6 Grains Monthly</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Custom Menu Planning</span>
                        </li>
                    </ul>
                    <button class="w-full bg-gray-100 text-gray-800 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
                        Choose Premium
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-green-600 to-emerald-600">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">Ready to Start Your Fresh Journey?</h2>
            <p class="text-green-100 text-xl mb-8 max-w-2xl mx-auto">Join 5000+ families who get fresh farm products daily</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" 
                   class="bg-white text-green-600 px-8 py-3 rounded-lg text-lg font-semibold hover:bg-green-50 transition duration-300">
                    Sign Up Free
                </a>
                <a href="tel:+919876543210" 
                   class="border-2 border-white text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-white hover:text-green-600 transition duration-300">
                    <i class="fas fa-phone mr-2"></i>Call: +91 9876543210
                </a>
            </div>
        </div>
    </section>
@endsection