@extends('layouts.app')

@section('title', 'Write a Review - SoleMate')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-sm p-8">
        <h1 class="text-2xl font-bold mb-2">Write a Review</h1>
        <p class="text-gray-600 mb-6">Product: <span class="font-semibold">{{ $product->name }}</span></p>

        <form action="{{ route('reviews.store', $product) }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block font-semibold mb-3">Your Rating</label>
                <div class="flex items-center space-x-2 rating-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" data-rating="{{ $i }}" class="rating-star text-3xl text-gray-300 hover:text-yellow-400 transition">
                            ★
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="rating" required>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Your Review (Optional)</label>
                <textarea name="comment" rows="6" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black"
                    placeholder="Tell others about your experience with this product..."></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('products.detail', $product->slug) }}" class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-black text-white rounded-lg hover:bg-gray-800 transition">
                    Submit Review
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let selectedRating = 0;
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('rating');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            selectedRating = parseInt(this.dataset.rating);
            ratingInput.value = selectedRating;

            stars.forEach((s, index) => {
                if (index < selectedRating) {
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
