@extends('layouts.app')

@section('title', 'Shop - SoleMate')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="lg:w-80 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                <h3 class="font-bold text-lg mb-4">Filters</h3>

                <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                    <!-- Categories -->
                    <div class="mb-6">
                        <h4 class="font-semibold mb-3">Categories</h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="categories[]" value="all" class="rounded border-gray-300 text-black focus:ring-black category-filter"
                                    {{ request()->input('categories') && in_array('all', request()->input('categories')) ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">All Products</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="categories[]" value="Running" class="rounded border-gray-300 text-black focus:ring-black category-filter"
                                    {{ request()->input('categories') && in_array('Running', request()->input('categories')) ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">Running</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="categories[]" value="Casual" class="rounded border-gray-300 text-black focus:ring-black category-filter"
                                    {{ request()->input('categories') && in_array('Casual', request()->input('categories')) ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">Casual</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="categories[]" value="Sports" class="rounded border-gray-300 text-black focus:ring-black category-filter"
                                    {{ request()->input('categories') && in_array('Sports', request()->input('categories')) ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">Sports</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="categories[]" value="Formal" class="rounded border-gray-300 text-black focus:ring-black category-filter"
                                    {{ request()->input('categories') && in_array('Formal', request()->input('categories')) ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">Formal</span>
                            </label>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-6">
                        <h4 class="font-semibold mb-3">Price Range</h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="price_range" value="all" class="border-gray-300 text-black focus:ring-black price-filter"
                                    {{ !request()->input('price_range') || request()->input('price_range') == 'all' ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">All</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="price_range" value="under_500" class="border-gray-300 text-black focus:ring-black price-filter"
                                    {{ request()->input('price_range') == 'under_500' ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">Under Rp 500.000</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="price_range" value="500_1000" class="border-gray-300 text-black focus:ring-black price-filter"
                                    {{ request()->input('price_range') == '500_1000' ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">Rp 500.000 - Rp 1.000.000</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="price_range" value="above_1000" class="border-gray-300 text-black focus:ring-black price-filter"
                                    {{ request()->input('price_range') == 'above_1000' ? 'checked' : '' }}>
                                <span class="ml-2 text-gray-700">Above Rp 1.000.000</span>
                            </label>
                        </div>
                    </div>

                    <!-- Sort By -->
                    <div class="mb-6">
                        <h4 class="font-semibold mb-3">Sort By</h4>
                        <select name="sort" class="w-full border-gray-300 rounded-lg text-sm focus:ring-black focus:border-black sort-select">
                            <option value="newest" {{ request()->input('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="price_low" {{ request()->input('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request()->input('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-black text-white py-2 rounded-lg hover:bg-gray-800 transition">
                        Apply Filters
                    </button>

                    <a href="{{ route('products.index') }}" class="block w-full text-center mt-2 text-gray-500 text-sm hover:text-black">
                        Clear Filters
                    </a>
                </form>
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">All Products</h1>
                <p class="text-gray-500">{{ $products->total() }} products found</p>
            </div>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="product-card bg-white rounded-xl overflow-hidden shadow-sm">
                        <a href="{{ route('products.detail', $product->slug) }}">
                            <div class="relative h-64 overflow-hidden bg-gray-100">
                                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <img src="https://placehold.co/400x400/000000/white?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute top-3 left-3">
                                    @if($product->stock > 0)
                                        <span class="bg-green-500 text-white text-xs px-2 py-1 rounded">In Stock</span>
                                    @else
                                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded">Out of Stock</span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-500 text-sm mb-1">{{ $product->category ?? 'Uncategorized' }}</p>
                                <h3 class="font-semibold text-lg mb-2 line-clamp-1">{{ $product->name }}</h3>
                                <div class="flex items-center justify-between">
                                    <p class="text-black font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                        <span class="text-sm text-gray-600 ml-1">4.8</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-xl">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <p class="text-gray-500 text-lg">No products found</p>
                    <a href="{{ route('products.index') }}" class="inline-block mt-4 bg-black text-white px-6 py-2 rounded-lg">Clear Filters</a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    // Auto-submit form when filters change
    document.querySelectorAll('.category-filter, .price-filter, .sort-select').forEach(el => {
        el.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
</script>
@endsection
