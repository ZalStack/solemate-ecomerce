@extends('layouts.app')

@section('title', 'Keranjang Belanja - SoleMate Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

    @if($carts->count() > 0)
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                @foreach($carts as $item)
                <div class="bg-white rounded-xl shadow-sm p-4 mb-4 flex items-center gap-4">
                    @if($item->product->image && file_exists(public_path('storage/' . $item->product->image)))
                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-lg">
                    @else
                        <img src="https://placehold.co/100x100/000000/white?text=Product" alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-lg">
                    @endif
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg">{{ $item->product->name }}</h3>
                        <p class="text-gray-600">Size: {{ $item->size }}</p>
                        <p class="text-black font-bold">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>

                        <form action="{{ route('cart.update', $item) }}" method="POST" class="mt-2 flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <label class="text-sm text-gray-600">Quantity:</label>
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                class="w-20 border-gray-300 rounded-md">
                            <button type="submit" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 transition">Update</button>
                        </form>
                    </div>
                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <div>
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h2 class="text-xl font-bold mb-4">Order Summary</h2>
                    <div class="space-y-2 border-b pb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-green-600">Free</span>
                        </div>
                    </div>
                    <div class="flex justify-between mt-4 pb-4 border-b">
                        <span class="font-bold text-lg">Total</span>
                        <span class="font-bold text-xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="block w-full bg-black text-white text-center py-3 rounded-lg font-semibold hover:bg-gray-800 transition mt-4">
                        Proceed to Checkout
                    </a>

                    <a href="{{ route('products.index') }}" class="block w-full bg-gray-200 text-black text-center py-3 rounded-lg font-semibold hover:bg-gray-300 transition mt-2">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-xl shadow-sm">
            <svg class="w-32 h-32 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.4 1.4a2 2 0 102.8 2.8L10 13m4 0l1.4 1.4a2 2 0 11-2.8 2.8L11 13"></path>
            </svg>
            <p class="text-gray-500 text-lg mb-4">Your cart is empty</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition">
                Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
