<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-900">Tambah Produk Baru</h1>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
        </div>
    </x-slot>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Info --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
                    <h3 class="font-bold text-gray-900">Informasi Produk</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Contoh: Kaos Polos Cotton Combed 30s">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slug (Opsional)</label>
                            <input type="text" name="slug" value="{{ old('slug') }}"
                                class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="auto-dibuat dari nama">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">SKU <span class="text-red-500">*</span></label>
                            <input type="text" name="sku" value="{{ old('sku') }}" required
                                class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="KPC-001">
                            @error('sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                        <input type="text" name="short_description" value="{{ old('short_description') }}"
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Ringkasan singkat produk (muncul di listing)">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label>
                        <textarea name="description" rows="5"
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Deskripsi detail produk...">{{ old('description') }}</textarea>
                    </div>
                </div>

                {{-- Images --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Foto Produk</h3>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center">
                        <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <input type="file" name="images[]" id="images" multiple accept="image/*"
                            class="block mx-auto text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                        <p class="text-xs text-gray-400 mt-2">JPG, PNG, WebP maksimal 2MB per file. Bisa pilih beberapa.</p>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Category & Brand --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-gray-900">Organisasi</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" required class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                        <select name="brand_id" class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Tanpa Brand</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-gray-900">Harga & Stok</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" value="{{ old('price') }}" required min="0"
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="0">
                        @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga Coret (Rp)</label>
                        <input type="number" name="compare_at_price" value="{{ old('compare_at_price') }}" min="0"
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Kosongkan jika tidak ada diskon">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required min="0"
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Batas Stok Menipis</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 10) }}" min="0"
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Berat (gram) <span class="text-red-500">*</span></label>
                        <input type="number" name="weight_grams" value="{{ old('weight_grams', 0) }}" required min="0"
                            class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                {{-- Visibility --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-3">
                    <h3 class="font-bold text-gray-900 mb-2">Visibilitas</h3>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', true) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-3 text-sm text-gray-700">Aktif (tampil di toko)</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                            {{ old('is_featured') ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-3 text-sm text-gray-700">Featured (tampil di homepage)</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-6 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                    Simpan Produk
                </button>
                <a href="{{ route('admin.products.index') }}" class="block text-center text-sm text-gray-500 hover:text-gray-700 mt-2">
                    Batal
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
