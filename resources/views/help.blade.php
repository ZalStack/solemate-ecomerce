@extends('layouts.app')

@section('title', 'Help Center - SoleMate')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-4">How Can We Help You?</h1>
        <p class="text-gray-600 text-lg">Find answers to common questions or contact our support team</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8 mb-12">
        <div class="bg-white rounded-xl shadow-sm p-6 text-center">
            <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Order Tracking</h3>
            <p class="text-gray-600 text-sm mb-4">Track your order status in real-time</p>
            <a href="{{ route('track.order.form') }}" class="text-black font-semibold hover:underline">Track Order →</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 text-center">
            <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Email Support</h3>
            <p class="text-gray-600 text-sm mb-4">support@solemate.com</p>
            <p class="text-gray-500 text-xs">Response within 24 hours</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 text-center">
            <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">WhatsApp Support</h3>
            <p class="text-gray-600 text-sm mb-4">+62 812-3456-7890</p>
            <p class="text-gray-500 text-xs">Mon-Fri, 9AM - 6PM</p>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-white rounded-xl shadow-sm p-8">
        <h2 class="text-2xl font-bold mb-6 text-center">Frequently Asked Questions</h2>

        <div class="space-y-4">
            <div x-data="{ open: false }" class="border rounded-lg">
                <button @click="open = !open" class="w-full text-left px-6 py-4 font-semibold flex justify-between items-center">
                    <span>How do I track my order?</span>
                    <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="px-6 pb-4 text-gray-600">
                    You can track your order by clicking the "Track Order" button above and entering your order ID. You'll receive a tracking number via email once your order is shipped.
                </div>
            </div>

            <div x-data="{ open: false }" class="border rounded-lg">
                <button @click="open = !open" class="w-full text-left px-6 py-4 font-semibold flex justify-between items-center">
                    <span>What payment methods do you accept?</span>
                    <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="px-6 pb-4 text-gray-600">
                    We accept various payment methods including Bank Transfer, Credit Card, GoPay, OVO, ShopeePay, and QRIS through our secure payment gateway.
                </div>
            </div>

            <div x-data="{ open: false }" class="border rounded-lg">
                <button @click="open = !open" class="w-full text-left px-6 py-4 font-semibold flex justify-between items-center">
                    <span>What is your return policy?</span>
                    <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="px-6 pb-4 text-gray-600">
                    We offer a 30-day return policy for unused items in original packaging. Contact our support team to initiate a return.
                </div>
            </div>

            <div x-data="{ open: false }" class="border rounded-lg">
                <button @click="open = !open" class="w-full text-left px-6 py-4 font-semibold flex justify-between items-center">
                    <span>How long does shipping take?</span>
                    <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" x-cloak class="px-6 pb-4 text-gray-600">
                    Standard shipping takes 3-5 business days for Java and 5-7 business days for other islands. Express shipping is available at checkout.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
