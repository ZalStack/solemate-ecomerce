@extends('layouts.admin')

@section('title', 'Review Management')
@section('header', 'Product Reviews')
@section('subheader', 'Manage customer reviews and ratings')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Total Reviews</p>
            <p class="text-2xl font-bold">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Pending Approval</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Approved Reviews</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['approved'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Average Rating</p>
            <p class="text-2xl font-bold">
                {{ number_format($stats['avg_rating'], 1) }}
                <span class="text-yellow-400 text-lg">★</span>
            </p>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="font-semibold text-lg">All Reviews</h3>
            <div class="flex gap-2">
                <button id="bulkApproveBtn" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Bulk Approve</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Rating</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Comment</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reviews as $review)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <input type="checkbox" class="review-checkbox" value="{{ $review->id }}">
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $review->product->name }}</td>
                        <td class="px-6 py-4 text-sm">{{ $review->user->name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="text-yellow-400">★</span>
                                <span class="ml-1 text-sm">{{ $review->rating }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm max-w-xs">
                            <div class="truncate">{{ $review->comment ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold {{ $review->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $review->is_approved ? 'Approved' : 'Pending' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $review->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                @if(!$review->is_approved)
                                <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="inline" onsubmit="return confirm('Delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">No reviews found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $reviews->links() }}
    </div>
</div>

<script>
    document.getElementById('selectAll')?.addEventListener('change', function() {
        document.querySelectorAll('.review-checkbox').forEach(cb => cb.checked = this.checked);
    });

    document.getElementById('bulkApproveBtn')?.addEventListener('click', function() {
        const ids = Array.from(document.querySelectorAll('.review-checkbox:checked')).map(cb => cb.value);
        if (ids.length === 0) {
            alert('Select at least one review');
            return;
        }

        fetch('{{ route("admin.reviews.bulk-approve") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ ids: ids })
        }).then(() => {
            location.reload();
        });
    });
</script>
@endsection
