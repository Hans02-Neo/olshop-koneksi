<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.customers.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Detail Pelanggan: {{ $user->name }}</h1>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Customer Info --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-3">
                        <span class="text-indigo-600 font-bold text-2xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <h2 class="font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                </div>
                <div class="space-y-3 border-t border-gray-50 pt-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Bergabung</span>
                        <span class="font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Total Pesanan</span>
                        <span class="font-semibold text-gray-900">{{ $user->orders->count() }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Total Belanja</span>
                        <span class="font-bold text-indigo-600">Rp{{ number_format($totalSpent, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Addresses --}}
            @if($user->addresses->count() > 0)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Alamat Tersimpan</h3>
                    <div class="space-y-3">
                        @foreach($user->addresses as $address)
                            <div class="p-3 bg-gray-50 rounded-xl">
                                <p class="text-xs font-bold text-gray-500 uppercase">{{ $address->label }}</p>
                                <p class="text-sm text-gray-900 mt-1">{{ $address->recipient_name }}</p>
                                <p class="text-xs text-gray-500">{{ $address->address_line }}, {{ $address->city }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Orders --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50">
                <h3 class="font-bold text-gray-900">Riwayat Pesanan</h3>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($user->orders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center px-6 py-4 hover:bg-gray-50 transition">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-900">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="text-right">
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
                    <div class="px-6 py-16 text-center text-gray-400 text-sm">
                        Belum ada pesanan
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>
