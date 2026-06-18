<x-admin-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-900">Dashboard</h1>
    </x-slot>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Revenue --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                    Bulan ini: Rp{{ number_format($revenueThisMonth, 0, ',', '.') }}
                </span>
            </div>
            <p class="text-2xl font-bold text-gray-900">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Pendapatan</p>
        </div>

        {{-- Total Orders --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                @if($pendingOrders > 0)
                    <span class="text-xs font-semibold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">
                        {{ $pendingOrders }} menunggu
                    </span>
                @endif
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalOrders) }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Pesanan</p>
        </div>

        {{-- Pending Payments --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                @if($pendingPayments > 0)
                    <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-1 rounded-full hover:bg-red-100 transition">
                        Verifikasi →
                    </a>
                @endif
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $pendingPayments }}</p>
            <p class="text-sm text-gray-500 mt-1">Pembayaran Menunggu</p>
        </div>

        {{-- Customers --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalCustomers) }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Pelanggan</p>
        </div>
    </div>

    {{-- Secondary KPI Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-indigo-600 rounded-2xl p-6 text-white">
            <p class="text-indigo-200 text-sm mb-1">Pesanan Bulan Ini</p>
            <p class="text-3xl font-bold">{{ $ordersThisMonth }}</p>
            <p class="text-indigo-200 text-xs mt-2">Pesanan baru dibuat bulan {{ now()->translatedFormat('F Y') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-3 h-3 bg-orange-400 rounded-full"></div>
                <p class="text-sm text-gray-500">Stok Menipis</p>
            </div>
            <p class="text-2xl font-bold text-orange-600">{{ $lowStockProducts }}</p>
            <p class="text-xs text-gray-400 mt-1">Produk di bawah threshold</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                <p class="text-sm text-gray-500">Stok Habis</p>
            </div>
            <p class="text-2xl font-bold text-red-600">{{ $outOfStockProducts }}</p>
            <p class="text-xs text-gray-400 mt-1">Produk perlu diisi ulang</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Recent Orders --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                <h2 class="font-bold text-gray-900">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-indigo-600 font-semibold hover:underline">Lihat semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse ($recentOrders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center px-6 py-4 hover:bg-gray-50 transition">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-900">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">{{ $order->user->name }} · {{ $order->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right ml-4">
                            <p class="text-sm font-bold text-indigo-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $order->status === 'completed'  ? 'bg-green-100 text-green-700'  : '' }}
                                {{ $order->status === 'pending'    ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-700'    : '' }}
                                {{ $order->status === 'cancelled'  ? 'bg-red-100 text-red-700'      : '' }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-gray-400 text-sm">
                        Belum ada pesanan
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                <h2 class="font-bold text-gray-900">Stok Menipis</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs text-indigo-600 font-semibold hover:underline">Kelola →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse ($lowStockList as $product)
                    <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center px-6 py-3 hover:bg-gray-50 transition">
                        <div class="w-8 h-8 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 mr-3">
                            @if($product->getFirstMediaUrl('products'))
                                <img src="{{ $product->getFirstMediaUrl('products') }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-gray-900 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400">{{ $product->category->name }}</p>
                        </div>
                        <span class="ml-2 text-xs font-bold {{ $product->stock_quantity == 0 ? 'text-red-600' : 'text-orange-600' }}">
                            {{ $product->stock_quantity }}
                        </span>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-gray-400 text-sm">
                        Semua stok aman ✓
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>
