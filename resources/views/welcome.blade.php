<x-shop-layout>
    {{-- Hero Section --}}
    <div class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-full mb-4">
                            <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                            Toko Online Terpercaya
                        </p>
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl leading-tight">
                            <span class="block">Belanja Produk</span>
                            <span class="block text-indigo-600">Berkualitas Tinggi</span>
                        </h1>
                        <p class="mt-4 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0 leading-relaxed">
                            Temukan koleksi produk pilihan terbaik dengan kualitas premium. Pengiriman cepat, harga bersaing, dan pengalaman belanja yang menyenangkan.
                        </p>
                        <div class="mt-8 sm:flex sm:justify-center lg:justify-start gap-4">
                            <a href="{{ route('shop.index') }}" class="btn-primary text-base px-8 py-3.5 shadow-lg shadow-indigo-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                Belanja Sekarang
                            </a>
                            @guest
                            <a href="{{ route('register') }}" class="btn-secondary text-base px-8 py-3.5 mt-3 sm:mt-0">
                                Daftar Gratis
                            </a>
                            @endguest
                        </div>

                        {{-- Trust badges --}}
                        <div class="mt-10 flex flex-wrap gap-4 sm:justify-center lg:justify-start">
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Transaksi Aman
                            </div>
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                                Pengiriman Cepat
                            </div>
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                Produk Terpilih
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        {{-- Hero Visual --}}
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            <div class="h-64 w-full bg-gradient-to-br from-indigo-50 via-indigo-100 to-purple-100 sm:h-80 md:h-96 lg:w-full lg:h-full flex items-center justify-center p-8 relative overflow-hidden">
                {{-- Decorative circles --}}
                <div class="absolute top-8 right-8 w-32 h-32 bg-indigo-200/40 rounded-full blur-2xl"></div>
                <div class="absolute bottom-8 left-8 w-40 h-40 bg-purple-200/40 rounded-full blur-2xl"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 bg-white/30 rounded-full blur-3xl"></div>

                {{-- Product showcase grid --}}
                <div class="relative grid grid-cols-2 gap-4 max-w-sm w-full">
                    @foreach($featuredProducts->take(4) as $product)
                    <div class="bg-white rounded-2xl p-3 shadow-lg border border-white/80 hover:-translate-y-1 transition duration-300">
                        <div class="aspect-square rounded-xl overflow-hidden bg-gray-50">
                            @if($product->getFirstMediaUrl('products'))
                                <img src="{{ $product->getFirstMediaUrl('products') }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </div>
                        <p class="text-xs font-semibold text-gray-800 mt-2 truncate">{{ $product->name }}</p>
                        <p class="text-xs font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Featured Categories --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="section-label mb-1">Jelajahi</p>
                <h2 class="section-title">Kategori Populer</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">
                Lihat semua →
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="group block">
                    <div class="aspect-square bg-white border border-gray-100 rounded-2xl flex flex-col items-center justify-center shadow-sm group-hover:shadow-md group-hover:border-indigo-200 group-hover:bg-indigo-50/50 transition-all duration-200 p-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mb-2 group-hover:bg-indigo-200 transition">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-700 text-center group-hover:text-indigo-700 transition leading-tight">{{ $category->name }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Featured Products --}}
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <p class="section-label mb-1">Pilihan Kami</p>
                    <h2 class="section-title">Produk Unggulan</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">
                    Lihat semua →
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <div class="product-card">
                        <div class="aspect-square bg-gray-50 overflow-hidden relative">
                            @if($product->getFirstMediaUrl('products'))
                                <img src="{{ $product->getFirstMediaUrl('products') }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-200">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            @if($product->compare_at_price > $product->price)
                                <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">SALE</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <p class="text-xs text-indigo-600 font-semibold uppercase tracking-wider mb-1">{{ $product->category->name }}</p>
                            <h3 class="font-bold text-gray-900 mb-2 text-sm leading-snug">
                                <a href="{{ route('shop.show', $product->slug) }}">
                                    <span class="absolute inset-0"></span>
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <div class="flex items-baseline gap-2">
                                <p class="text-base font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                @if($product->compare_at_price)
                                    <p class="text-xs text-gray-400 line-through">Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- CTA Banner --}}
            <div class="mt-12 bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-3xl p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-white text-xl font-bold">Temukan lebih banyak produk</h3>
                    <p class="text-indigo-200 text-sm mt-1">Ratusan produk berkualitas siap dikirim ke seluruh Indonesia</p>
                </div>
                <a href="{{ route('shop.index') }}" class="flex-shrink-0 inline-flex items-center gap-2 bg-white text-indigo-600 font-bold px-6 py-3 rounded-full hover:bg-indigo-50 transition shadow-lg">
                    Jelajahi Toko
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</x-shop-layout>
