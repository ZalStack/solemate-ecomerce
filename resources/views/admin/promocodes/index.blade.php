@extends('layouts.admin')

@section('title', 'Promo Codes Management')
@section('header', 'Promo Codes')
@section('subheader', 'Manage discount codes and promotions')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex justify-between items-center">
        <div class="relative">
            <input type="text" id="searchInput" placeholder="Search promo codes..."
                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg w-80 focus:outline-none focus:ring-2 focus:ring-black">
            <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <a href="{{ route('admin.promocodes.create') }}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Add Promo Code</span>
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Discount</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Min Purchase</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Valid Until</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Used</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($promoCodes as $promo)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            @if($promo->product)
                                <div class="flex items-center space-x-3">
                                    @if($promo->product->image && file_exists(public_path('storage/' . $promo->product->image)))
                                        <img src="{{ asset('storage/' . $promo->product->image) }}" class="w-10 h-10 rounded-lg object-cover">
                                    @else
                                        <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-medium">{{ $promo->product->name }}</p>
                                        <p class="text-xs text-gray-500">Specific product</p>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium">All Products</p>
                                        <p class="text-xs text-gray-500">Store-wide discount</p>
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-mono font-bold text-sm bg-gray-100 px-2 py-1 rounded">{{ $promo->code }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $promo->name }}</td>
                        <td class="px-6 py-4">
                            @if($promo->type == 'percentage')
                                <span class="text-green-600 font-semibold">{{ $promo->value }}% OFF</span>
                            @else
                                <span class="text-green-600 font-semibold">Rp {{ number_format($promo->value, 0, ',', '.') }} OFF</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">Rp {{ number_format($promo->min_purchase, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm {{ Carbon\Carbon::now()->gt($promo->valid_until) ? 'text-red-500' : '' }}">
                            {{ Carbon\Carbon::parse($promo->valid_until)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</td>
                        <td class="px-6 py-4">
                            @if($promo->is_active && $promo->isValid())
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Active</span>
                            @elseif(!$promo->is_active)
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Inactive</span>
                            @else
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Expired</span>
                            @endif
                        </tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.promocodes.edit', $promo) }}" class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.promocodes.toggle', $promo) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-800" title="Toggle Status">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </button>
                                </form>
                                <form action="{{ route('admin.promocodes.destroy', $promo) }}" method="POST" class="inline" onsubmit="return confirm('Delete this promo code?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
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
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p>No promo codes found</p>
                            <a href="{{ route('admin.promocodes.create') }}" class="inline-block mt-2 text-black hover:underline">Create your first promo code →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $promoCodes->links() }}
    </div>
</div>

<script>
    document.getElementById('searchInput')?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
@endsection
