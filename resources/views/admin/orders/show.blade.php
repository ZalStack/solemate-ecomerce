@extends('layouts.admin')

@section('title', 'Order Details')
@section('header', 'Order Details')
@section('subheader', 'Order #' . $order->reference)

@section('content')
<div class="space-y-6">
    <!-- Order Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-4">Order Information</h3>
            <div class="space-y-2 text-sm">
                <p><span class="text-gray-500">Order ID:</span> {{ $order->reference }}</p>
                <p><span class="text-gray-500">Date:</span> {{ $order->created_at->format('d M Y H:i') }}</p>
                <p><span class="text-gray-500">Status:</span>
                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold {{ $order->status_badge }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                <p><span class="text-gray-500">Payment:</span> {{ $order->payment_type ?? 'Not paid' }}</p>
                @if($order->tracking_number)
                    <p><span class="text-gray-500">Tracking:</span> {{ $order->tracking_number }}</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-4">Customer Information</h3>
            <div class="space-y-2 text-sm">
                <p><span class="text-gray-500">Name:</span> {{ $order->customer_name }}</p>
                <p><span class="text-gray-500">Email:</span> {{ $order->customer_email }}</p>
                <p><span class="text-gray-500">Phone:</span> {{ $order->customer_phone }}</p>
                <p><span class="text-gray-500">Address:</span> {{ $order->shipping_address }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-4">Actions</h3>
            <div class="space-y-3">
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-2">
                    @csrf
                    @method('PUT')
                    <select name="status" class="w-full border-gray-300 rounded-lg text-sm">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Done</option>
                        <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="expired" {{ $order->status == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    <button type="submit" class="w-full bg-black text-white py-2 rounded-lg hover:bg-gray-800 transition">
                        Update Status
                    </button>
                </form>

                <form action="{{ route('admin.orders.send-invoice', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                        📱 Send Invoice via WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-lg">Order Items</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Size</th>
                        <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-6 py-4 text-sm">{{ $item->product_name }}</td>
                        <td class="px-6 py-4 text-sm">{{ $item->size }}</td>
                        <td class="px-6 py-4 text-sm text-center">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-sm text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-right font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right font-bold">Total</td>
                        <td class="px-6 py-4 text-right font-bold text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Transaction Logs -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-lg">Transaction History</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @foreach($order->transactionLogs as $log)
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-sm">{{ ucfirst($log->action) }}</p>
                        <p class="text-xs text-gray-500">{{ $log->description }}</p>
                    </div>
                    <p class="text-xs text-gray-400">{{ $log->created_at->format('d M Y H:i:s') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="flex justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-gray-600 hover:text-black">← Back to Orders</a>
        <a href="{{ route('track.order', $order->reference) }}" target="_blank" class="text-black hover:underline">View Tracking Page →</a>
    </div>
</div>
@endsection
