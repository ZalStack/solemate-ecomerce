@extends('layouts.admin')

@section('title', 'Create Promo Code')
@section('header', 'Create Promo Code')
@section('subheader', 'Add a new discount code for customers')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('admin.promocodes.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-semibold mb-2">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" required
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black uppercase"
                        placeholder="SUMMER2024">
                    <p class="text-xs text-gray-500 mt-1">Unique code customers will enter (uppercase)</p>
                    @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-2">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black"
                        placeholder="Summer Sale 2024">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-semibold mb-2">Type <span class="text-red-500">*</span></label>
                    <select name="type" id="type" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                        <option value="percentage" {{ old('type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Fixed Amount (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-2">Value <span class="text-red-500">*</span></label>
                    <input type="number" name="value" step="0.01" value="{{ old('value') }}" required
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black"
                        placeholder="10 or 50000">
                    @error('value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-semibold mb-2">Minimum Purchase (Rp)</label>
                    <input type="number" name="min_purchase" value="{{ old('min_purchase', 0) }}" required
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                    @error('min_purchase') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-2">Maximum Discount (Optional)</label>
                    <input type="number" name="max_discount" value="{{ old('max_discount') }}"
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black"
                        placeholder="Leave empty for no limit">
                    <p class="text-xs text-gray-500 mt-1">Only for percentage type</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-semibold mb-2">Valid From <span class="text-red-500">*</span></label>
                    <input type="date" name="valid_from" value="{{ old('valid_from') }}" required
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                    @error('valid_from') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-2">Valid Until <span class="text-red-500">*</span></label>
                    <input type="date" name="valid_until" value="{{ old('valid_until') }}" required
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                    @error('valid_until') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-semibold mb-2">Usage Limit (Optional)</label>
                    <input type="number" name="usage_limit" value="{{ old('usage_limit') }}"
                        class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black"
                        placeholder="Leave empty for unlimited">
                    <p class="text-xs text-gray-500 mt-1">Maximum number of times this code can be used</p>
                </div>
                <div>
                    <label class="block font-semibold mb-2">Specific Product (Optional)</label>
                    <select name="product_id" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                        <option value="">All Products</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Apply discount only to specific product</p>
                </div>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                        class="rounded border-gray-300 text-black focus:ring-black">
                    <span class="ml-2 text-sm text-gray-700">Active (code can be used immediately)</span>
                </label>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.promocodes.index') }}" class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800">Create Promo Code</button>
            </div>
        </form>
    </div>
</div>
@endsection
