@extends('layouts.app')

@section('title', 'My Wishlist - SoleMate')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Wishlist</h1>

    @if($wishlists->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($wishlists as $item)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden product-card">
                <a href="{{ route('products.detail', $item->product->slug) }}">
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        @if($item->product->image && file_exists(public_path('storage/' . $item->product->image)))
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @else
                            <img src="https://placehold.co/400x400/e5e5e5/333333?text={{ urlencode($item->product->name) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @endif
                        <div class="absolute top-3 right-3">
                            <form action="{{ route('wishlist.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-white rounded-full p-2 shadow-md hover:bg-red-50">
                                    <svg class="w-4 h-4 text-red-500 fill-current" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-1">{{ $item->product->name }}</h3>
                        <p class="text-gray-500 text-sm mb-2">{{ $item->product->category }}</p>
                        <p class="text-black font-bold text-xl">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('products.detail', $item->product->slug) }}" class="flex-1 bg-black text-white text-center py-2 rounded-lg text-sm hover:bg-gray-800">
                                View Product
                            </a>
                            <form action="{{ route('wishlist.move-to-cart', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-gray-200 px-3 py-2 rounded-lg hover:bg-gray-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.4 1.4a2 2 0 102.8 2.8L10 13m4 0l1.4 1.4a2 2 0 11-2.8 2.8L11 13"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-xl shadow-sm">
            <svg class="w-32 h-32 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
            <p class="text-gray-500 text-lg mb-4">Your wishlist is empty</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition">
                Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
