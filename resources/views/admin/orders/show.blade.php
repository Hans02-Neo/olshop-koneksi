<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-xl font-bold text-gray-900">Pesanan: {{ $order->order_number }}</h1>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left: Order Items + Customer --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Order Items --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50">
                    <h3 class="font-bold text-gray-900">Item Pesanan</h3>
                </div>
                <div class="p-6 space-y-4">
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                            <div class="h-14 w-14 bg-white rounded-xl overflow-hidden shrink-0 border border-gray-100">
                                @if($item->product && $item->product->getFirstMediaUrl('products'))
                                    <img src="{{ $item->product->getFirstMediaUrl('products') }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-gray-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-gray-900">{{ $item->display_name ?? ($item->product_name ?? ($item->product?->name ?? 'Produk Dihapus')) }}</p>
                                <p class="text-xs text-gray-500">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="text-sm font-bold text-gray-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 pb-6">
                    <div class="border-t border-gray-100 pt-4 flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total Pesanan</span>
                        <span class="text-xl font-bold text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Customer Info --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-900 mb-4">Informasi Pelanggan</h3>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-xs font-bold uppercase text-gray-400 mb-1">Nama</p>
                        <p class="text-sm text-gray-900">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-gray-400 mb-1">Email</p>
                        <p class="text-sm text-gray-900">{{ $order->user->email }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase text-gray-400 mb-1">Alamat Pengiriman</p>
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <p class="text-sm text-gray-600 whitespace-pre-line">{{ $order->shipping_address }}</p>
                    </div>
                </div>
                @if($order->notes)
                    <div class="mt-4">
                        <p class="text-xs font-bold uppercase text-gray-400 mb-1">Catatan</p>
                        <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

            {{-- Status History --}}
            @if($order->statusHistories && $order->statusHistories->count() > 0)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Riwayat Status</h3>
                    <div class="space-y-3">
                        @foreach($order->statusHistories as $history)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 rounded-full bg-indigo-400 mt-1.5 flex-shrink-0"></div>
                                <div>
                                    <p class="text-sm text-gray-900">
                                        <span class="font-semibold">{{ ucfirst($history->old_status ?? 'Baru') }}</span>
                                        <span class="text-gray-400 mx-1">→</span>
                                        <span class="font-semibold text-indigo-600">{{ ucfirst($history->new_status) }}</span>
                                    </p>
                                    <p class="text-xs text-gray-400">{{ $history->changed_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Right: Manage Order --}}
        <div class="space-y-6">
            {{-- Update Status --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-900 mb-4">Kelola Pesanan</h3>
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase text-gray-400 mb-2">Status Saat Ini</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                        {{ $order->status === 'completed'  ? 'bg-green-100 text-green-700'  : '' }}
                        {{ $order->status === 'pending'    ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-700'    : '' }}
                        {{ $order->status === 'cancelled'  ? 'bg-red-100 text-red-700'      : '' }}">
                        {{ $order->status_label ?? ucfirst($order->status) }}
                    </span>
                </div>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Ubah Status</label>
                        <select name="status" id="status-select" class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                            <option value="shipped"    {{ $order->status === 'shipped'    ? 'selected' : '' }}>Dikirim</option>
                            <option value="completed"  {{ $order->status === 'completed'  ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    
                    <div class="mb-4 {{ $order->status === 'shipped' ? '' : 'hidden' }}" id="tracking-number-container">
                        <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Nomor Resi</label>
                        <input type="text" name="tracking_number" value="{{ $order->shipment->tracking_number ?? '' }}" class="block w-full border-gray-200 rounded-xl text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Masukkan Nomor Resi">
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2.5 px-4 rounded-xl hover:bg-indigo-700 transition text-sm">
                        Perbarui Status
                    </button>
                </form>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const statusSelect = document.getElementById('status-select');
                    const trackingContainer = document.getElementById('tracking-number-container');
                    
                    statusSelect.addEventListener('change', function() {
                        if (this.value === 'shipped') {
                            trackingContainer.classList.remove('hidden');
                        } else {
                            trackingContainer.classList.add('hidden');
                        }
                    });
                });
            </script>

            {{-- Payment Info --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-900 mb-4">Informasi Pembayaran</h3>
                @if($order->payment)
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Metode</span>
                            <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $order->payment->payment_method)) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Status</span>
                            <span class="font-semibold
                                {{ $order->payment->status === 'confirmed' ? 'text-green-600' : '' }}
                                {{ $order->payment->status === 'pending'   ? 'text-yellow-600' : '' }}
                                {{ $order->payment->status === 'rejected'  ? 'text-red-600' : '' }}">
                                {{ ucfirst($order->payment->status) }}
                            </span>
                        </div>
                        @if($order->payment->proof_image)
                            <div>
                                <p class="text-xs text-gray-400 mb-2">Bukti Transfer</p>
                                <a href="{{ Storage::url($order->payment->proof_image) }}" target="_blank"
                                   class="inline-flex items-center text-xs text-indigo-600 font-semibold underline hover:text-indigo-800">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    Lihat Bukti
                                </a>
                            </div>
                        @endif
                        @if($order->paid_at)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Dikonfirmasi</span>
                                <span class="font-semibold">{{ $order->paid_at->format('d M Y') }}</span>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada pembayaran</p>
                @endif
            </div>

            {{-- Financial Summary --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-900 mb-4">Ringkasan Finansial</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span class="text-green-600 font-semibold">GRATIS</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-gray-100 pt-3">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="text-lg font-bold text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
