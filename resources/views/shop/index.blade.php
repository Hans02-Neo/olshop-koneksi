<x-shop-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row gap-8">
            {{-- Sidebar Filters --}}
            <aside class="w-full md:w-64 shrink-0">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm sticky top-24">
                    <h2 class="font-bold text-lg mb-6 text-gray-900">Filter</h2>

                    {{-- Categories --}}
                    <div class="mb-6">
                        <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-3">Kategori</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('shop.index', array_merge(request()->except('category'), [])) }}"
                                   class="flex items-center text-sm {{ !request('category') ? 'text-indigo-600 font-bold' : 'text-gray-600 hover:text-indigo-600' }} transition">
                                    @if(!request('category'))
                                        <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full mr-2"></span>
                                    @endif
                                    Semua Kategori
                                </a>
                            </li>
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('shop.index', array_merge(request()->except('category'), ['category' => $category->slug])) }}"
                                       class="flex items-center text-sm {{ request('category') == $category->slug ? 'text-indigo-600 font-bold' : 'text-gray-600 hover:text-indigo-600' }} transition">
                                        @if(request('category') == $category->slug)
                                            <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full mr-2"></span>
                                        @endif
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Brands --}}
                    @if($brands->count() > 0)
                    <div class="mb-6 border-t border-gray-50 pt-5">
                        <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-3">Brand</h3>
                        <ul class="space-y-2">
                            @foreach($brands as $brand)
                                <li>
                                    <a href="{{ route('shop.index', array_merge(request()->except('brand'), ['brand' => $brand->slug])) }}"
                                       class="flex items-center text-sm {{ request('brand') == $brand->slug ? 'text-indigo-600 font-bold' : 'text-gray-600 hover:text-indigo-600' }} transition">
                                        @if(request('brand') == $brand->slug)
                                            <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full mr-2"></span>
                                        @endif
                                        {{ $brand->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Harga --}}
                    <div class="border-t border-gray-50 pt-5">
                        <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-3">Rentang Harga</h3>
                        <form method="GET" action="{{ route('shop.index') }}" class="space-y-3">
                            @foreach(request()->except(['min_price', 'max_price']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <div class="flex gap-2 items-center">
                                <input type="number" name="min_price" placeholder="Min"
                                    value="{{ request('min_price') }}"
                                    class="w-full border-gray-200 rounded-lg text-xs focus:ring-indigo-500 focus:border-indigo-500 py-1.5">
                                <span class="text-gray-400 text-xs">—</span>
                                <input type="number" name="max_price" placeholder="Max"
                                    value="{{ request('max_price') }}"
                                    class="w-full border-gray-200 rounded-lg text-xs focus:ring-indigo-500 focus:border-indigo-500 py-1.5">
                            </div>
                            <button type="submit" class="w-full py-1.5 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-lg hover:bg-indigo-100 transition">
                                Terapkan
                            </button>
                        </form>
                    </div>

                    {{-- Stock Filter --}}
                    <div class="border-t border-gray-50 pt-5 mt-5">
                        <label class="flex items-center cursor-pointer">
                            <a href="{{ route('shop.index', array_merge(request()->except('in_stock'), request('in_stock') ? [] : ['in_stock' => '1'])) }}"
                               class="flex items-center text-sm text-gray-600 hover:text-indigo-600 transition">
                                <span class="w-4 h-4 border-2 rounded mr-2 flex items-center justify-center {{ request('in_stock') ? 'border-indigo-600 bg-indigo-600' : 'border-gray-300' }}">
                                    @if(request('in_stock'))
                                        <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </span>
                                Stok Tersedia
                            </a>
                        </label>
                    </div>

                    {{-- Reset Filter --}}
                    @if(request()->anyFilled(['category', 'brand', 'min_price', 'max_price', 'in_stock', 'search']))
                        <div class="border-t border-gray-50 pt-4 mt-4">
                            <a href="{{ route('shop.index') }}" class="text-xs text-red-500 hover:text-red-700 font-semibold">
                                ✕ Reset Semua Filter
                            </a>
                        </div>
                    @endif
                </div>
            </aside>

            {{-- Product Grid --}}
            <div class="flex-1">
                {{-- Header --}}
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">
                            @if($selectedCategory)
                                {{ $selectedCategory->name }}
                            @elseif(request('search'))
                                Hasil pencarian: "{{ request('search') }}"
                            @else
                                Semua Produk
                            @endif
                        </h1>
                        <p class="text-sm text-gray-500 mt-0.5">{{ $products->total() }} produk ditemukan</p>
                    </div>
                    <div>
                        <form method="GET" action="{{ route('shop.index') }}" class="flex items-center gap-2">
                            @foreach(request()->except('sort') as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <select name="sort" onchange="this.form.submit()"
                                class="border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500 py-2">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            </select>
                        </form>
                    </div>
                </div>

                {{-- Product Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products as $product)
                        <div class="group relative bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300">
                            <div class="aspect-square bg-gray-50 overflow-hidden relative">
                                @if($product->getFirstMediaUrl('products'))
                                    <img src="{{ $product->getFirstMediaUrl('products') }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-200">
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif

                                {{-- Badges --}}
                                <div class="absolute top-3 left-3 flex flex-col gap-1">
                                    @if($product->compare_at_price > $product->price)
                                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">SALE</span>
                                    @endif
                                    @if($product->stock_quantity == 0)
                                        <span class="bg-gray-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">Habis</span>
                                    @elseif($product->stock_quantity <= $product->low_stock_threshold)
                                        <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">Hampir Habis</span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-5">
                                <p class="text-xs text-indigo-600 font-semibold uppercase tracking-wider mb-1">{{ $product->category->name }}</p>
                                <h3 class="font-bold text-gray-900 mb-2 text-sm leading-snug">
                                    <a href="{{ route('shop.show', $product->slug) }}" class="hover:text-indigo-600 transition">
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
                    @empty
                        <div class="col-span-full py-24 text-center">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">Tidak ada produk ditemukan</p>
                            <p class="text-gray-400 text-sm mt-1">Coba ubah filter pencarian Anda</p>
                            <a href="{{ route('shop.index') }}" class="mt-4 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">
                                Lihat semua produk →
                            </a>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-shop-layout>
