<x-shop-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
         x-data="{
             activeTab: 'deskripsi',
             activeImage: '{{ $product->getFirstMediaUrl('products') }}'
         }">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            {{-- Product Images --}}
            <div class="space-y-4">
                {{-- Main Image --}}
                <div class="aspect-square bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
                    <img :src="activeImage || ''" alt="{{ $product->name }}"
                         class="w-full h-full object-cover transition duration-300"
                         x-show="activeImage">
                    @if(!$product->getFirstMediaUrl('products'))
                        <div class="w-full h-full flex items-center justify-center text-gray-200">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if($product->getMedia('products')->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($product->getMedia('products') as $index => $media)
                        <button type="button"
                                @click="activeImage = '{{ $media->getUrl() }}'"
                                class="aspect-square bg-white rounded-xl border-2 overflow-hidden transition-all duration-150 focus:outline-none"
                                :class="activeImage === '{{ $media->getUrl() }}'
                                    ? 'border-indigo-500 shadow-md shadow-indigo-100 scale-105'
                                    : 'border-gray-100 hover:border-indigo-300'">
                            <img src="{{ $media->getUrl() }}" alt="Gambar {{ $index + 1 }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div class="flex flex-col">
                {{-- Breadcrumb --}}
                <nav class="flex items-center text-sm text-gray-400 mb-6 flex-wrap gap-1">
                    <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600 transition">{{ $product->category->name }}</a>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-gray-700 font-medium">{{ $product->name }}</span>
                </nav>

                {{-- Category badge --}}
                <span class="inline-flex self-start mb-3 text-xs font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                    {{ $product->category->name }}
                </span>

                <h1 class="text-3xl font-bold text-gray-900 mb-4 leading-tight">{{ $product->name }}</h1>

                {{-- Price --}}
                <div class="flex items-center gap-3 mb-6">
                    <p class="text-3xl font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @if($product->compare_at_price)
                        <p class="text-lg text-gray-400 line-through">Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}</p>
                        <span class="bg-red-100 text-red-600 text-xs font-bold px-2.5 py-1 rounded-lg">
                            HEMAT {{ round((($product->compare_at_price - $product->price) / $product->compare_at_price) * 100) }}%
                        </span>
                    @endif
                </div>

                {{-- Short description --}}
                <p class="text-gray-600 mb-6 leading-relaxed">{{ $product->short_description }}</p>

                {{-- Product meta --}}
                <div class="bg-gray-50 rounded-2xl p-4 space-y-3 mb-6">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-gray-500 uppercase tracking-wider text-xs">Ketersediaan</span>
                        @if($product->stock_quantity > 5)
                            <span class="flex items-center gap-1.5 text-green-600 font-bold">
                                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                Tersedia ({{ $product->stock_quantity }} tersisa)
                            </span>
                        @elseif($product->stock_quantity > 0)
                            <span class="flex items-center gap-1.5 text-orange-600 font-bold">
                                <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
                                Hampir Habis ({{ $product->stock_quantity }} tersisa)
                            </span>
                        @else
                            <span class="flex items-center gap-1.5 text-red-600 font-bold">
                                <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                Stok Habis
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between text-sm border-t border-gray-100 pt-3">
                        <span class="font-semibold text-gray-500 uppercase tracking-wider text-xs">SKU</span>
                        <span class="text-gray-700 font-mono text-xs bg-white px-2 py-1 rounded-lg border border-gray-100">{{ $product->sku }}</span>
                    </div>
                    @if($product->brand)
                        <div class="flex items-center justify-between text-sm border-t border-gray-100 pt-3">
                            <span class="font-semibold text-gray-500 uppercase tracking-wider text-xs">Brand</span>
                            <a href="{{ route('shop.index', ['brand' => $product->brand->slug]) }}" class="text-indigo-600 font-bold hover:underline text-sm">{{ $product->brand->name }}</a>
                        </div>
                    @endif
                </div>

                {{-- Add to Cart --}}
                <form action="{{ route('cart.add') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex items-center bg-gray-50 border border-gray-200 rounded-full overflow-hidden">
                        <label class="sr-only">Jumlah</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}"
                               class="w-20 bg-transparent border-none focus:ring-0 text-center font-bold text-sm py-3.5 outline-none"
                               {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                    </div>
                    <button type="submit"
                            class="flex-1 flex items-center justify-center gap-2 font-bold py-3.5 px-6 rounded-full transition-all duration-150
                                   {{ $product->stock_quantity > 0
                                       ? 'bg-indigo-600 text-white hover:bg-indigo-700 active:scale-95 shadow-lg shadow-indigo-200 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2'
                                       : 'bg-gray-100 text-gray-400 cursor-not-allowed' }}"
                            {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>{{ $product->stock_quantity > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}</span>
                    </button>
                </form>

                {{-- Share / Wishlist hints --}}
                <div class="mt-4 flex items-center gap-2 text-xs text-gray-400">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Transaksi aman & terenkripsi
                </div>
            </div>
        </div>

        {{-- Description Tabs --}}
        <div class="mt-20">
            {{-- Tab headers --}}
            <div class="border-b border-gray-100">
                <nav class="flex space-x-8" x-data>
                    <button @click="activeTab = 'deskripsi'"
                            class="py-4 px-1 text-sm font-semibold border-b-2 transition-colors duration-150"
                            :class="activeTab === 'deskripsi'
                                ? 'border-indigo-600 text-indigo-600'
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-200'">
                        Deskripsi
                    </button>
                    <button @click="activeTab = 'spesifikasi'"
                            class="py-4 px-1 text-sm font-semibold border-b-2 transition-colors duration-150"
                            :class="activeTab === 'spesifikasi'
                                ? 'border-indigo-600 text-indigo-600'
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-200'">
                        Spesifikasi
                    </button>
                    <button @click="activeTab = 'pengiriman'"
                            class="py-4 px-1 text-sm font-semibold border-b-2 transition-colors duration-150"
                            :class="activeTab === 'pengiriman'
                                ? 'border-indigo-600 text-indigo-600'
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-200'">
                        Pengiriman
                    </button>
                </nav>
            </div>

            {{-- Tab Deskripsi --}}
            <div x-show="activeTab === 'deskripsi'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="py-8 prose max-w-none text-gray-600 leading-relaxed">
                {!! nl2br(e($product->description)) !!}
            </div>

            {{-- Tab Spesifikasi --}}
            <div x-show="activeTab === 'spesifikasi'"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="py-8">
                <div class="bg-gray-50 rounded-2xl overflow-hidden">
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td class="px-6 py-3 font-semibold text-gray-500 w-40">SKU</td>
                                <td class="px-6 py-3 text-gray-800 font-mono">{{ $product->sku }}</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3 font-semibold text-gray-500">Kategori</td>
                                <td class="px-6 py-3 text-gray-800">{{ $product->category->name }}</td>
                            </tr>
                            @if($product->brand)
                            <tr>
                                <td class="px-6 py-3 font-semibold text-gray-500">Brand</td>
                                <td class="px-6 py-3 text-gray-800">{{ $product->brand->name }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td class="px-6 py-3 font-semibold text-gray-500">Stok</td>
                                <td class="px-6 py-3 text-gray-800">{{ $product->stock_quantity }} unit</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab Pengiriman --}}
            <div x-show="activeTab === 'pengiriman'"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="py-8 space-y-4">
                <div class="flex items-start gap-4 p-4 bg-green-50 rounded-2xl border border-green-100">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-green-800 text-sm">Pengiriman Gratis</p>
                        <p class="text-green-700 text-xs mt-0.5">Nikmati pengiriman gratis ke seluruh wilayah Indonesia.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 bg-indigo-50 rounded-2xl border border-indigo-100">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-indigo-800 text-sm">Jaminan Kualitas</p>
                        <p class="text-indigo-700 text-xs mt-0.5">Produk 100% original dan telah melewati proses quality control.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->count() > 0)
            <div class="mt-20">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="section-title">Produk Serupa</h2>
                    <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">
                        Lihat semua →
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <div class="product-card">
                            <div class="aspect-square bg-gray-50 overflow-hidden relative">
                                @if($related->getFirstMediaUrl('products'))
                                    <img src="{{ $related->getFirstMediaUrl('products') }}" alt="{{ $related->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-200">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <p class="text-xs text-indigo-600 font-semibold uppercase tracking-wider mb-1">{{ $related->category->name }}</p>
                                <h3 class="font-bold text-gray-900 mb-2 text-sm">
                                    <a href="{{ route('shop.show', $related->slug) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $related->name }}
                                    </a>
                                </h3>
                                <div class="flex items-baseline gap-2">
                                    <p class="font-bold text-gray-900">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                                    @if($related->compare_at_price)
                                        <p class="text-xs text-gray-400 line-through">Rp {{ number_format($related->compare_at_price, 0, ',', '.') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-shop-layout>
