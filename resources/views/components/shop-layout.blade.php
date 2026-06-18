<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Koneksi Store') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-900">

    {{-- Navigation --}}
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo + Desktop Nav --}}
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600 tracking-tight">
                        KONEKSI<span class="text-gray-900">STORE</span>
                    </a>
                    <div class="hidden space-x-6 sm:ml-10 sm:flex">
                        <a href="{{ route('home') }}"
                           class="text-sm font-medium {{ request()->routeIs('home') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">
                            Beranda
                        </a>
                        <a href="{{ route('shop.index') }}"
                           class="text-sm font-medium {{ request()->routeIs('shop.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">
                            Toko
                        </a>
                    </div>
                </div>

                {{-- Right Side --}}
                <div class="flex items-center space-x-4">
                    {{-- Search --}}
                    <form action="{{ route('shop.index') }}" method="GET" class="hidden md:flex items-center">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Cari produk..."
                                   class="text-sm border border-gray-200 rounded-full px-4 py-1.5 pr-9 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-56 transition outline-none">
                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-600 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                    </form>

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-400 hover:text-indigo-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @php $cartCount = app(\App\Services\CartService::class)->getItemCount(); @endphp
                        @if($cartCount > 0)
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-indigo-600 rounded-full">
                                {{ $cartCount > 9 ? '9+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- User Menu --}}
                    @auth
                        <div class="relative hidden sm:block" x-data="{ open: false }">
                            <button @click="open = !open"
                                    class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-indigo-600 transition focus:outline-none">
                                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <span class="text-indigo-600 text-xs font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                </div>
                                <span class="hidden md:block">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-1.5 z-50 origin-top-right">
                                <a href="{{ route('orders.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Pesanan Saya
                                </a>
                                <a href="{{ route('addresses.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Alamat Saya
                                </a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Profil Saya
                                </a>
                                <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        Notifikasi
                                    </span>
                                    @if(Auth::user()->unreadNotifications->count() > 0)
                                        <span class="text-xs bg-red-100 text-red-700 font-bold px-1.5 py-0.5 rounded-full">{{ Auth::user()->unreadNotifications->count() }}</span>
                                    @endif
                                </a>
                                @if(Auth::user()->roles()->whereIn('slug', ['admin', 'merchant', 'super-admin'])->exists())
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-indigo-600 font-semibold hover:bg-indigo-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Panel Admin
                                    </a>
                                @endif
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">Masuk</a>
                            <a href="{{ route('register') }}" class="text-sm font-semibold bg-indigo-600 text-white px-4 py-2 rounded-full hover:bg-indigo-700 transition shadow-sm shadow-indigo-200">Daftar</a>
                        </div>
                    @endauth

                    {{-- Mobile Hamburger --}}
                    <button @click="mobileOpen = !mobileOpen" class="sm:hidden p-2 text-gray-400 hover:text-gray-600 transition">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="sm:hidden border-t border-gray-100 bg-white shadow-lg">
            <div class="px-4 py-3 space-y-1">
                <form action="{{ route('shop.index') }}" method="GET" class="mb-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari produk..."
                           class="w-full text-sm border border-gray-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </form>
                <a href="{{ route('home') }}" class="flex items-center gap-2 py-2.5 text-sm font-medium text-gray-700 border-b border-gray-50">Beranda</a>
                <a href="{{ route('shop.index') }}" class="flex items-center gap-2 py-2.5 text-sm font-medium text-gray-700 border-b border-gray-50">Toko</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="flex items-center gap-2 py-2.5 text-sm text-gray-700 border-b border-gray-50">Pesanan Saya</a>
                    <a href="{{ route('addresses.index') }}" class="flex items-center gap-2 py-2.5 text-sm text-gray-700 border-b border-gray-50">Alamat Saya</a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 py-2.5 text-sm text-gray-700 border-b border-gray-50">Profil Saya</a>
                    <a href="{{ route('notifications.index') }}" class="flex items-center justify-between py-2.5 text-sm text-gray-700 border-b border-gray-50">
                        Notifikasi
                        @if(Auth::user()->unreadNotifications->count() > 0)
                            <span class="text-xs bg-red-100 text-red-700 font-bold px-1.5 py-0.5 rounded-full">{{ Auth::user()->unreadNotifications->count() }}</span>
                        @endif
                    </a>
                    @if(Auth::user()->roles()->whereIn('slug', ['admin', 'merchant', 'super-admin'])->exists())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 py-2.5 text-sm text-indigo-600 font-semibold border-b border-gray-50">Panel Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-left py-2.5 text-sm text-red-600 font-medium">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 py-2.5 text-sm text-gray-700 border-b border-gray-50">Masuk</a>
                    <a href="{{ route('register') }}" class="flex items-center gap-2 py-2.5 text-sm font-semibold text-indigo-600">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Toast Notifications (auto-dismiss) --}}
    @if(session('success') || session('error') || session('info'))
        <div
            x-data="{
                show: true,
                init() { setTimeout(() => this.show = false, 4000) }
            }"
            x-show="show"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-[-10px]"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-[-10px]"
            class="fixed top-20 right-4 z-[100] w-full max-w-sm"
        >
            @if(session('success'))
                <div class="toast toast-success">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <p class="flex-1">{{ session('success') }}</p>
                    <button @click="show = false" class="flex-shrink-0 text-green-400 hover:text-green-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="toast toast-error">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <p class="flex-1">{{ session('error') }}</p>
                    <button @click="show = false" class="flex-shrink-0 text-red-400 hover:text-red-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
            @if(session('info'))
                <div class="toast toast-info">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <p class="flex-1">{{ session('info') }}</p>
                    <button @click="show = false" class="flex-shrink-0 text-indigo-400 hover:text-indigo-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-100 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">
                        KONEKSI<span class="text-gray-900">STORE</span>
                    </a>
                    <p class="mt-3 text-sm text-gray-500 max-w-xs">Solusi toko online modern dan terpercaya untuk UMKM Indonesia. Belanja mudah, aman, dan cepat.</p>
                    <div class="flex items-center gap-3 mt-5">
                        <span class="inline-flex items-center gap-1.5 text-xs text-gray-400 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100">
                            <svg class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Pembayaran Aman
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs text-gray-400 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-100">
                            <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                            Pengiriman Cepat
                        </span>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4 text-sm">Navigasi</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Beranda</a></li>
                        <li><a href="{{ route('shop.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Toko</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Pesanan Saya</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4 text-sm">Akun</h4>
                    <ul class="space-y-2.5">
                        @auth
                            <li><a href="{{ route('profile.edit') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Profil Saya</a></li>
                            <li><a href="{{ route('addresses.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Alamat Saya</a></li>
                            <li><a href="{{ route('notifications.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Notifikasi</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">Daftar</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-100 mt-10 pt-6 flex flex-col sm:flex-row justify-between items-center gap-2">
                <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} Koneksi Store · PT Koneksi Jaringan Indonesia</p>
                <p class="text-gray-300 text-xs">Dibuat dengan ♥ di Indonesia</p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
