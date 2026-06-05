<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SoleMate Store') - Premium Footwear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { font-family: 'Inter', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%); }
        .product-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        [x-cloak] { display: none !important; }
        .cart-badge { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .dropdown-menu { transition: all 0.2s ease; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Top Bar -->
    <div class="bg-black text-white text-sm py-2">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span>✨ Free Shipping for orders over Rp 500.000</span>
                <span>|</span>
                <span>🔄 30 Days Return Policy</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('help') }}" class="hover:text-gray-300 transition">Help</a>
                <a href="{{ route('track.order.form') }}" class="hover:text-gray-300 transition">Track Order</a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-black rounded-xl flex items-center justify-center">
                        <span class="text-white text-xl font-bold">S</span>
                    </div>
                    <span class="text-2xl font-bold text-black">SoleMate</span>
                </a>

                <!-- Navigation Links - Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-black font-medium transition {{ request()->routeIs('home') ? 'text-black font-bold' : '' }}">Home</a>
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-black font-medium transition {{ request()->routeIs('products.*') ? 'text-black font-bold' : '' }}">Shop</a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-black font-medium transition">Dashboard</a>
                        @else
                            <a href="{{ route('customer.orders.index') }}" class="text-gray-700 hover:text-black font-medium transition {{ request()->routeIs('customer.orders.*') ? 'text-black font-bold' : '' }}">My Orders</a>
                            <a href="{{ route('wishlist.index') }}" class="text-gray-700 hover:text-black font-medium transition {{ request()->routeIs('wishlist.*') ? 'text-black font-bold' : '' }}">Wishlist</a>
                        @endif
                    @endauth
                </div>

                <!-- Right Icons -->
                <div class="flex items-center space-x-6">
                    @auth
                        <!-- Search (optional) -->
                        <button class="text-gray-700 hover:text-black md:block hidden">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-2 text-gray-700 hover:text-black focus:outline-none">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak class="absolute right-0 w-64 bg-white rounded-lg shadow-xl mt-2 z-50" @click.away="open = false">
                                <div class="p-4 border-b">
                                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                                    <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                                </div>
                                <div class="py-2">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 transition">My Profile</a>

                                    @if(!auth()->user()->isAdmin())
                                        <a href="{{ route('customer.orders.index') }}" class="block px-4 py-2 hover:bg-gray-100 transition">My Orders</a>
                                        <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 hover:bg-gray-100 transition">My Wishlist</a>
                                        <a href="{{ route('customer.reviews.index') }}" class="block px-4 py-2 hover:bg-gray-100 transition">My Reviews</a>
                                        <div class="border-t my-2"></div>
                                        <a href="{{ route('track.order.form') }}" class="block px-4 py-2 hover:bg-gray-100 transition">Track Order</a>
                                        <a href="{{ route('help') }}" class="block px-4 py-2 hover:bg-gray-100 transition">Help Center</a>
                                    @endif

                                    <div class="border-t my-2"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600 transition">Logout</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Cart - Only for customers -->
                        @if(!auth()->user()->isAdmin())
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                            @endphp
                            <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-black transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.4 1.4a2 2 0 102.8 2.8L10 13m4 0l1.4 1.4a2 2 0 11-2.8 2.8L11 13"></path>
                                </svg>
                                @if($cartCount > 0)
                                    <span class="absolute -top-2 -right-2 bg-black text-white text-xs rounded-full w-5 h-5 flex items-center justify-center cart-badge">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-black font-medium transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">Sign Up</a>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
            <div class="px-4 py-2 space-y-2">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700">Home</a>
                <a href="{{ route('products.index') }}" class="block py-2 text-gray-700">Shop</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-700">Dashboard</a>
                    @else
                        <a href="{{ route('customer.orders.index') }}" class="block py-2 text-gray-700">My Orders</a>
                        <a href="{{ route('wishlist.index') }}" class="block py-2 text-gray-700">Wishlist</a>
                        <a href="{{ route('customer.reviews.index') }}" class="block py-2 text-gray-700">My Reviews</a>
                        <a href="{{ route('cart.index') }}" class="block py-2 text-gray-700">Cart</a>
                        <a href="{{ route('track.order.form') }}" class="block py-2 text-gray-700">Track Order</a>
                        <a href="{{ route('help') }}" class="block py-2 text-gray-700">Help</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="w-full text-left py-2 text-red-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-gray-700">Login</a>
                    <a href="{{ route('register') }}" class="block py-2 text-gray-700">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-black text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                            <span class="text-black text-lg font-bold">S</span>
                        </div>
                        <span class="text-xl font-bold">SoleMate</span>
                    </div>
                    <p class="text-gray-400 text-sm">Premium footwear for modern lifestyle. Step up your style with SoleMate.</p>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Shop</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition">All Products</a></li>
                        <li><a href="#" class="hover:text-white transition">New Arrivals</a></li>
                        <li><a href="#" class="hover:text-white transition">Best Sellers</a></li>
                        <li><a href="#" class="hover:text-white transition">Sale</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('help') }}" class="hover:text-white transition">Help Center</a></li>
                        <li><a href="{{ route('track.order.form') }}" class="hover:text-white transition">Track Order</a></li>
                        <li><a href="#" class="hover:text-white transition">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-white transition">Returns</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Contact</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li>Email: support@solemate.com</li>
                        <li>Phone: +62 812-3456-7890</li>
                        <li>WhatsApp: +62 812-3456-7890</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2024 SoleMate Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
