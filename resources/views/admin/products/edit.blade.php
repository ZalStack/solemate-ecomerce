@extends('layouts.admin')

@section('title', 'Edit Produk - SoleMate Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Produk: {{ $product->name }}</h1>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-2">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Kategori</label>
                <select name="category" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                    <option value="">Pilih Kategori</option>
                    <option value="Running" {{ $product->category == 'Running' ? 'selected' : '' }}>Running</option>
                    <option value="Casual" {{ $product->category == 'Casual' ? 'selected' : '' }}>Casual</option>
                    <option value="Sports" {{ $product->category == 'Sports' ? 'selected' : '' }}>Sports</option>
                    <option value="Formal" {{ $product->category == 'Formal' ? 'selected' : '' }}>Formal</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-semibold mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                    @error('price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-semibold mb-2">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                    @error('stock') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Ukuran (pisahkan dengan koma)</label>
                <input type="text" name="size" value="{{ old('size', $product->size) }}" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Gambar Saat Ini</label>
                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded mb-2">
                @else
                    <p class="text-gray-500">Tidak ada gambar</p>
                @endif
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Ganti Gambar</label>
                <input type="file" name="image" accept="image/*" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, GIF (Max: 2MB)</p>
                @error('image') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
