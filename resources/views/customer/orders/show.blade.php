@extends('layouts.app')

@section('title', 'Detail Pesanan - SoleMate Store')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold">Detail Pesanan</h1>
            <p class="text-gray-600">Order ID: {{ $order->reference }}</p>
        </div>

        <div class="p-6">
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="font-semibold mb-2">Informasi Pemesan</h3>
                    <p>Nama: {{ $order->customer_name }}</p>
                    <p>Email: {{ $order->customer_email }}</p>
                    <p>Telepon: {{ $order->customer_phone }}</p>
                </div>
                <div>
                    <h3 class="font-semibold mb-2">Alamat Pengiriman</h3>
                    <p>{{ $order->shipping_address }}</p>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="font-semibold mb-2">Status Pesanan</h3>
                <span class="inline-block px-3 py-1 rounded text-sm font-semibold
                    @if($order->status == 'paid') bg-green-100 text-green-800
                    @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status == 'shipped') bg-blue-100 text-blue-800
                    @elseif($order->status == 'done') bg-gray-100 text-gray-800
                    @else bg-red-100 text-red-800
                    @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="mb-6">
                <h3 class="font-semibold mb-2">Produk yang Dibeli</h3>
                <div class="border rounded-lg overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left p-3">Produk</th>
                                <th class="text-left p-3">Ukuran</th>
                                <th class="text-center p-3">Jumlah</th>
                                <th class="text-right p-3">Harga</th>
                                <th class="text-right p-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr class="border-t">
                                <td class="p-3">{{ $item->product_name }}</td>
                                <td class="p-3">{{ $item->size }}</td>
                                <td class="text-center p-3">{{ $item->quantity }}</td>
                                <td class="text-right p-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-right p-3">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t">
                            <tr>
                                <td colspan="4" class="text-right p-3 font-bold">Total</td>
                                <td class="text-right p-3 font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('customer.orders.index') }}" class="text-gray-600 hover:text-black">← Kembali ke Riwayat</a>
                @if($order->status == 'pending')
                    <a href="{{ route('products.index') }}" class="bg-black text-white px-4 py-2 rounded hover:bg-gray-800">
                        Lanjutkan Belanja
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
