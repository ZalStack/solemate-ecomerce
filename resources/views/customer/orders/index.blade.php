@extends('layouts.app')

@section('title', 'Riwayat Pesanan - SoleMate Store')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold mb-8">Riwayat Pesanan</h1>

        @if ($orders->count() > 0)
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-600 text-sm">Order ID: {{ $order->reference }}</p>
                                <p class="text-gray-600 text-sm">Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <span
                                    class="inline-block px-3 py-1 rounded text-sm font-semibold
                            @if ($order->status == 'paid') bg-green-100 text-green-800
                            @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'shipped') bg-blue-100 text-blue-800
                            @elseif($order->status == 'done') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            @foreach ($order->items as $item)
                                <div class="flex justify-between mb-2">
                                    <div>
                                        <span class="font-semibold">{{ $item->product_name }}</span>
                                        <span class="text-gray-600 text-sm"> (Ukuran: {{ $item->size }})
                                            x{{ $item->quantity }}</span>
                                    </div>
                                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t pt-4 mt-4">
                            <div class="flex justify-between">
                                <span class="font-bold">Total</span>
                                <span class="font-bold text-xl">Rp
                                    {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('customer.orders.show', $order) }}" class="text-black hover:underline">View
                                Details →</a>
                            <form action="{{ route('order.reorder', $order) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800 text-sm font-semibold">
                                    Buy Again →
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-600 text-lg mb-4">Anda belum memiliki pesanan</p>
                <a href="{{ route('products.index') }}"
                    class="inline-block bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                    Belanja Sekarang
                </a>
            </div>
        @endif
    </div>
@endsection
