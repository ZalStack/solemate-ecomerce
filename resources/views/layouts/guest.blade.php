<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex">

        <!-- Left Side -->
        <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-black to-gray-800 text-white items-center justify-center p-12">

            <div class="max-w-md">
                <h1 class="text-5xl font-bold mb-6">
                    SoleMate
                </h1>

                <p class="text-lg text-gray-300 leading-relaxed">
                    Platform penjualan sepatu modern dengan pengalaman belanja yang cepat,
                    aman, dan nyaman.
                </p>

                <div class="mt-10">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff"
                        alt="Shoes"
                        class="rounded-2xl shadow-2xl">
                </div>
            </div>

        </div>

        <!-- Right Side -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6">

            <div class="w-full max-w-md bg-white shadow-xl rounded-3xl p-8">

                {{ $slot }}

            </div>

        </div>

    </div>

</body>
</html>
