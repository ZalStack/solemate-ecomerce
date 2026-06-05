@extends('layouts.app')

@section('title', 'Premium Footwear - SoleMate')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white">
    <div class="max-w-7xl mx-auto px-4 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center space-x-2 bg-white/10 rounded-full px-4 py-2 mb-6">
                    <span class="text-sm">🔥 Limited Edition</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">Step Into<br>Premium Comfort</h1>
                <p class="text-gray-300 text-lg mb-8">Discover the perfect blend of style and comfort with our latest collection of premium footwear.</p>
                <div class="flex space-x-4">
                    <a href="{{ route('products.index') }}" class="bg-white text-black px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition transform hover:scale-105">
                        Shop Now
                    </a>
                    <a href="#" class="border border-white px-8 py-3 rounded-lg font-semibold hover:bg-white/10 transition">
                        View Collection
                    </a>
                </div>
                <div class="flex space-x-8 mt-8 pt-8 border-t border-white/10">
                    <div>
                        <p class="text-2xl font-bold">50+</p>
                        <p class="text-sm text-gray-300">Premium Brands</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">5000+</p>
                        <p class="text-sm text-gray-300">Happy Customers</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">30 Days</p>
                        <p class="text-sm text-gray-300">Return Policy</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent to-black/20 rounded-2xl"></div>
                <img src="https://images.unsplash.com/photo-1606107557195-0e29a4b5b4a4?w=600" alt="Hero Shoes" class="rounded-2xl shadow-2xl">
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Shop by Category</h2>
            <p class="text-gray-600">Find your perfect pair from our curated collections</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <div class="category-card cursor-pointer bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl">
                <div class="h-40 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <span class="text-6xl">
                        @switch($category)
                            @case('Running') 👟 @break
                            @case('Casual') 👞 @break
                            @case('Sports') ⚽ @break
                            @case('Formal') 👔 @break
                        @endswitch
                    </span>
                </div>
                <div class="p-4 text-center">
                    <h3 class="font-semibold text-lg">{{ $category }}</h3>
                    <p class="text-gray-500 text-sm">From premium brands</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest Products -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold mb-2">New Arrivals</h2>
                <p class="text-gray-600">Discover our latest collection</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-black font-semibold hover:underline">View All →</a>
        </div>

        @if($latestProducts->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($latestProducts as $product)
                <div class="product-card bg-white rounded-xl overflow-hidden shadow-sm">
                    <a href="{{ route('products.detail', $product->slug) }}">
                        <div class="relative h-64 overflow-hidden bg-gray-100">
                            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://via.placeholder.com/400x400?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @endif
                            <div class="absolute top-3 right-3 bg-white rounded-full p-2 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-lg mb-1">{{ $product->name }}</h3>
                            <p class="text-gray-500 text-sm mb-2">{{ $product->category }}</p>
                            <div class="flex items-center justify-between">
                                <p class="text-black font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                @if($product->stock > 0)
                                    <span class="text-green-600 text-sm">In Stock</span>
                                @else
                                    <span class="text-red-600 text-sm">Out of Stock</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500">No products available</p>
            </div>
        @endif
    </div>
</section>

<!-- Features -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">Quality Guarantee</h3>
                <p class="text-gray-600">100% authentic products from official brands</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">Fast Shipping</h3>
                <p class="text-gray-600">Free shipping on orders over Rp 500.000</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">Secure Payment</h3>
                <p class="text-gray-600">Multiple payment methods available</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-16 bg-black text-white">
    <div class="max-w-3xl mx-auto text-center px-4">
        <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
        <p class="text-gray-400 mb-8">Get 10% off your first order and be the first to know about new arrivals</p>
        <div class="flex max-w-md mx-auto">
            <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-l-lg text-black">
            <button class="bg-white text-black px-6 py-3 rounded-r-lg font-semibold hover:bg-gray-100 transition">Subscribe</button>
        </div>
    </div>
</section>
@endsection
