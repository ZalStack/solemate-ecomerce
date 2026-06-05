@extends('layouts.app')

@section('title', 'Profile - SoleMate Store')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-8">Profile Saya</h1>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">Informasi Profile</h2>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block font-semibold mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
            </div>

            <div>
                <label class="block font-semibold mb-2">Alamat</label>
                <textarea name="address" rows="3" class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                Update Profile
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Update Password</h2>

        <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold mb-2">Password Saat Ini</label>
                <input type="password" name="current_password" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                @error('current_password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Password Baru</label>
                <input type="password" name="password" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
            </div>

            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection
