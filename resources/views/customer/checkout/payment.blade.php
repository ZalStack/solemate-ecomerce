@extends('layouts.app')

@section('title', 'Pembayaran - SoleMate Store')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <h1 class="text-3xl font-bold mb-4">Pembayaran</h1>
        <p class="text-gray-600 mb-6">Klik tombol di bawah untuk melanjutkan ke pembayaran</p>

        <button id="pay-button" class="bg-black text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-800 transition">
            Bayar Sekarang
        </button>

        <div class="mt-4">
            <p class="text-sm text-gray-500">Order ID: {{ $order->reference }}</p>
            <p class="text-sm text-gray-500">Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    const payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function() {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = '{{ route("customer.orders.index") }}';
            },
            onPending: function(result) {
                window.location.href = '{{ route("customer.orders.index") }}';
            },
            onError: function(result) {
                alert('Pembayaran gagal! Silakan coba lagi.');
                window.location.href = '{{ route("cart.index") }}';
            }
        });
    });
</script>
@endsection
