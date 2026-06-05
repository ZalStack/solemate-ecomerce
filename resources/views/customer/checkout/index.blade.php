@extends('layouts.app')

@section('title', 'Checkout - SoleMate Store')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.process') }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
                @csrf

                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-4">Informasi Pengiriman</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block font-semibold mb-2">Alamat Lengkap</label>
                            <textarea name="shipping_address" rows="3" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">{{ old('shipping_address', $user->address) }}</textarea>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Nomor Telepon</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" required
                                class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-4">Produk yang Dibeli</h2>
                    @foreach($carts as $item)
                    <div class="flex justify-between py-2 border-b">
                        <div>
                            <span class="font-semibold">{{ $item->product->name }}</span>
                            <span class="text-gray-600 text-sm"> (Ukuran: {{ $item->size }}) x{{ $item->quantity }}</span>
                        </div>
                        <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>

                <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition">
                    Lanjutkan ke Pembayaran
                </button>
            </form>
        </div>

        <div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Ringkasan Pesanan</h2>
                <div class="border-t pt-4">
                    <div class="flex justify-between mb-2">
                        <span>Total</span>
                        <span class="font-bold text-xl">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
