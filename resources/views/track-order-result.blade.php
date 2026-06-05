@extends('layouts.app')

@section('title', 'Order Status - SoleMate')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="bg-black text-white px-6 py-4">
            <h1 class="text-xl font-bold">Order Status</h1>
            <p class="text-sm text-gray-300">Order ID: {{ $order->reference }}</p>
        </div>

        <div class="p-6">
            <!-- Status Timeline -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="text-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mx-auto {{ $order->status == 'pending' ? 'bg-black text-white' : 'bg-green-500 text-white' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-xs mt-2 font-semibold">Order Placed</p>
                        <p class="text-xs text-gray-500">{{ $order->created_at->format('d M') }}</p>
                    </div>
                    <div class="flex-1 h-1 {{ $order->status != 'pending' ? 'bg-green-500' : 'bg-gray-300' }}"></div>

                    <div class="text-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mx-auto {{ in_array($order->status, ['paid', 'shipped', 'done']) ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-xs mt-2 font-semibold">Payment</p>
                        <p class="text-xs text-gray-500">{{ $order->paid_at ? $order->paid_at->format('d M') : '-' }}</p>
                    </div>
                    <div class="flex-1 h-1 {{ in_array($order->status, ['shipped', 'done']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>

                    <div class="text-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mx-auto {{ in_array($order->status, ['shipped', 'done']) ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <p class="text-xs mt-2 font-semibold">Shipped</p>
                    </div>
                    <div class="flex-1 h-1 {{ $order->status == 'done' ? 'bg-green-500' : 'bg-gray-300' }}"></div>

                    <div class="text-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mx-auto {{ $order->status == 'done' ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                        </div>
                        <p class="text-xs mt-2 font-semibold">Delivered</p>
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="font-semibold mb-2">Order Information</h3>
                    <p class="text-sm">Status:
                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p class="text-sm">Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    <p class="text-sm">Payment: {{ $order->payment_type ?? 'Pending' }}</p>
                    @if($order->tracking_number)
                        <p class="text-sm">Tracking Number: <strong>{{ $order->tracking_number }}</strong></p>
                    @endif
                </div>
                <div>
                    <h3 class="font-semibold mb-2">Shipping Address</h3>
                    <p class="text-sm">{{ $order->shipping_address }}</p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="border-t pt-4">
                <h3 class="font-semibold mb-3">Order Items</h3>
                <div class="space-y-2">
                    @foreach($order->items as $item)
                    <div class="flex justify-between text-sm">
                        <div>
                            {{ $item->product_name }} (Size: {{ $item->size }}) x{{ $item->quantity }}
                        </div>
                        <div>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>
                <div class="border-t mt-3 pt-3 flex justify-between font-bold">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-block bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
