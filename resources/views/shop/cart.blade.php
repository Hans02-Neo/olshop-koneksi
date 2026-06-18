<x-shop-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Header --}}
        <div class="mb-8">
            <nav class="flex items-center text-sm text-gray-400 gap-1 mb-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-gray-700 font-medium">Keranjang Belanja</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
        </div>

        @if(count($cart) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                {{-- Cart Items --}}
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cart as $id => $item)
                        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
                            {{-- Image --}}
                            <a href="{{ route('shop.show', $item['slug']) }}" class="flex-shrink-0">
                                <div class="h-24 w-24 bg-gray-50 rounded-2xl overflow-hidden border border-gray-100">
                                    @if($item['image'])
                                        <img src="{{ $item['image'] }}" class="h-full w-full object-cover hover:scale-105 transition duration-300" alt="{{ $item['name'] }}">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center text-gray-200">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                </div>
                            </a>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('shop.show', $item['slug']) }}" class="font-bold text-gray-900 hover:text-indigo-600 transition leading-snug block mb-1">
                                    {{ $item['name'] }}
                                </a>
                                <p class="text-indigo-600 font-bold text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    Subtotal: <span class="text-gray-700 font-semibold">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                </p>
                            </div>

                            {{-- Quantity + Remove --}}
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-1 bg-gray-50 rounded-full border border-gray-100 p-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                           class="w-14 bg-transparent border-none focus:ring-0 text-center font-bold text-sm outline-none">
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-white rounded-full shadow-sm text-xs font-bold text-indigo-600 hover:bg-indigo-50 transition">
                                        Ubah
                                    </button>
                                </form>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition"
                                            title="Hapus dari keranjang">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach

                    <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-indigo-600 transition mt-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Lanjut belanja
                    </a>
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-white p-7 rounded-3xl border border-gray-100 shadow-md sticky top-24">
                        <h2 class="text-lg font-bold text-gray-900 mb-6">Ringkasan Pesanan</h2>

                        {{-- Item count --}}
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <span>Jumlah produk</span>
                            <span class="font-semibold text-gray-700">{{ count($cart) }} item</span>
                        </div>

                        <div class="space-y-3 pb-4">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span class="text-xs italic text-gray-400">Dihitung saat checkout</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex justify-between items-center mb-6">
                            <span class="font-bold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="btn-primary w-full text-base py-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            Lanjut ke Checkout
                        </a>

                        <div class="mt-4 flex items-center justify-center gap-2 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Checkout aman & terenkripsi
                        </div>
                    </div>
                </div>
            </div>

        @else
            {{-- Empty Cart --}}
            <div class="bg-white py-24 rounded-3xl border border-gray-100 shadow-sm text-center">
                <div class="mb-6 flex justify-center">
                    <div class="p-6 bg-indigo-50 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Anda Kosong</h2>
                <p class="text-gray-500 mb-8 max-w-sm mx-auto">Belum ada produk di keranjang. Yuk mulai belanja dan temukan produk favoritmu!</p>
                <a href="{{ route('shop.index') }}" class="btn-primary text-base px-10 py-4">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</x-shop-layout>
