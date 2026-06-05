@extends('layouts.app')

@section('title', 'Track Order - SoleMate')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-sm p-8">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold mb-2">Track Your Order</h1>
            <p class="text-gray-600">Enter your order ID to check the status</p>
        </div>

        <form action="{{ route('track.order.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block font-semibold mb-2">Order ID</label>
                <input type="text" name="order_id" placeholder="e.g., SOLE-1234567890-1" required
                    class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                <p class="text-xs text-gray-500 mt-1">Enter your order ID from the confirmation email</p>
            </div>
            <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition">
                Track Order
            </button>
        </form>

        <div class="mt-8 pt-8 border-t text-center">
            <p class="text-sm text-gray-500">Need help? <a href="{{ route('help') }}" class="text-black hover:underline">Contact Support</a></p>
        </div>
    </div>
</div>
@endsection
