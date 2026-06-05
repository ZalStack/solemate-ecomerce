@extends('layouts.app')

@section('title', $product->name . ' - SoleMate Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid md:grid-cols-2 gap-8">
        <!-- Product Image -->
        <div class="bg-gray-100 rounded-xl overflow-hidden relative">
            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-cover">
            @else
                <img src="https://placehold.co/600x600/e5e5e5/333333?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="w-full h-auto object-cover">
            @endif

            <!-- Wishlist Button -->
            @auth
                @if(auth()->user()->role === 'customer')
                    <button onclick="toggleWishlist({{ $product->id }})"
                            id="wishlist-btn-{{ $product->id }}"
                            class="absolute top-4 right-4 bg-white rounded-full p-3 shadow-md hover:shadow-lg transition">
                        <svg id="wishlist-icon-{{ $product->id }}" class="w-6 h-6 {{ $isInWishlist ? 'text-red-500 fill-current' : 'text-gray-400' }}" fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>
                @endif
            @endauth
        </div>

        <!-- Product Info -->
        <div>
            <h1 class="text-3xl font-bold mb-2">{{ $product->name }}</h1>
            <p class="text-gray-600 mb-4">{{ $product->category ?? 'Uncategorized' }}</p>

            <!-- Rating Display -->
            <div class="flex items-center mb-4">
                <div class="flex items-center">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $averageRating ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                        </svg>
                    @endfor
                </div>
                <span class="ml-2 text-sm text-gray-600">({{ $totalReviews }} reviews)</span>
            </div>

            <p class="text-3xl font-bold text-black mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

            @if($product->stock > 0)
                <p class="text-green-600 mb-4">✓ Stok Tersedia: {{ $product->stock }}</p>
            @else
                <p class="text-red-600 mb-4">✗ Stok Habis</p>
            @endif

            <div class="mb-4">
                <h3 class="font-semibold mb-2">Deskripsi Produk</h3>
                <p class="text-gray-700">{{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}</p>
            </div>

            @if($product->stock > 0)
                @auth
                    @if(auth()->user()->role === 'customer')
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block font-semibold mb-2">Pilih Ukuran</label>
                            <select name="size" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                                <option value="">Pilih Ukuran</option>
                                @if($product->size)
                                    @foreach(explode(',', $product->size) as $size)
                                        <option value="{{ trim($size) }}">Size {{ trim($size) }}</option>
                                    @endforeach
                                @else
                                    <option value="One Size">One Size</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Jumlah</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                class="w-32 border-gray-300 rounded-lg focus:ring-black focus:border-black">
                        </div>

                        <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition">
                            Tambah ke Keranjang
                        </button>
                    </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full bg-black text-white py-3 rounded-lg font-semibold text-center hover:bg-gray-800 transition">
                        Login untuk Membeli
                    </a>
                @endauth
            @endif
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-16">
        <h2 class="text-2xl font-bold mb-6">Customer Reviews</h2>

        @auth
            @if(auth()->user()->role === 'customer')
                @php
                    $hasPurchased = \App\Models\Order::where('user_id', auth()->id())
                        ->whereHas('items', function($q) use ($product) {
                            $q->where('product_id', $product->id);
                        })->exists();
                    $userReview = $reviews->where('user_id', auth()->id())->first();
                @endphp

                @if($hasPurchased && !$userReview)
                    <div class="bg-gray-50 rounded-xl p-6 mb-8">
                        <h3 class="font-semibold mb-3">Write a Review</h3>
                        <form action="{{ route('reviews.store', $product) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="block text-sm font-medium mb-2">Rating</label>
                                <div class="flex items-center space-x-1 rating-input">
                                    @for($i = 1; $i <= 5; $i++)
                                        <button type="button" data-rating="{{ $i }}" class="rating-star text-2xl text-gray-300 hover:text-yellow-400 transition">★</button>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="rating-value" required>
                            </div>
                            <div class="mb-3">
                                <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black" placeholder="Share your experience with this product..."></textarea>
                            </div>
                            <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">Submit Review</button>
                        </form>
                    </div>
                @endif
            @endif
        @endauth

        @if($reviews->count() > 0)
            <div class="space-y-4">
                @foreach($reviews as $review)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-semibold">{{ substr($review->user->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold">{{ $review->user->name }}</p>
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-700">{{ $review->comment }}</p>
                            <p class="text-xs text-gray-400 mt-2">{{ $review->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 bg-gray-50 rounded-xl">
                <p class="text-gray-500">Belum ada review untuk produk ini.</p>
                <p class="text-sm text-gray-400 mt-1">Jadilah yang pertama memberikan review!</p>
            </div>
        @endif
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-16">
        <h2 class="text-2xl font-bold mb-6">Produk Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition">
                <a href="{{ route('products.detail', $related->slug) }}">
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        @if($related->image && file_exists(public_path('storage/' . $related->image)))
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                        @else
                            <img src="https://placehold.co/400x400/e5e5e5/333333?text={{ urlencode($related->name) }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2">{{ $related->name }}</h3>
                        <p class="text-black font-bold">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function toggleWishlist(productId) {
    fetch(`/wishlist/toggle/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        const icon = document.getElementById(`wishlist-icon-${productId}`);
        if (data.status === 'added') {
            icon.classList.add('text-red-500', 'fill-current');
            icon.setAttribute('fill', 'currentColor');
            Swal.fire('Success', 'Added to wishlist!', 'success');
        } else {
            icon.classList.remove('text-red-500', 'fill-current');
            icon.setAttribute('fill', 'none');
            Swal.fire('Success', 'Removed from wishlist!', 'success');
        }
    });
}

// Rating stars
document.querySelectorAll('.rating-star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.dataset.rating;
        document.getElementById('rating-value').value = rating;

        document.querySelectorAll('.rating-star').forEach((s, i) => {
            if (i < rating) {
                s.classList.add('text-yellow-400');
                s.classList.remove('text-gray-300');
            } else {
                s.classList.remove('text-yellow-400');
                s.classList.add('text-gray-300');
            }
        });
    });
});
</script>
@endsection
