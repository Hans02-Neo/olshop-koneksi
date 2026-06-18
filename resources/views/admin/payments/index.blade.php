<x-admin-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-gray-900">Manajemen Pembayaran</h1>
    </x-slot>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        {{-- Tabs --}}
        <div class="border-b border-gray-100 px-6">
            <nav class="flex space-x-6 -mb-px">
                @foreach(['all' => 'Semua', 'pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'rejected' => 'Ditolak'] as $key => $label)
                    <a href="{{ route('admin.payments.index', ['status' => $key]) }}"
                       class="py-4 text-sm font-medium border-b-2 transition
                              {{ (request('status', 'all') === $key) ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Bukti Transfer</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-bold text-gray-900">{{ $payment->order->order_number }}</p>
                                <p class="text-xs text-gray-400">{{ $payment->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-medium text-gray-900">{{ $payment->order->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $payment->order->user->email }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->proof_image)
                                    <a href="{{ Storage::url($payment->proof_image) }}" target="_blank"
                                       class="inline-flex items-center text-xs text-indigo-600 font-semibold underline hover:text-indigo-800">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $payment->status === 'confirmed' ? 'bg-green-100 text-green-700'  : '' }}
                                    {{ $payment->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $payment->status === 'rejected'  ? 'bg-red-100 text-red-700'       : '' }}">
                                    {{ $payment->status === 'confirmed' ? 'Dikonfirmasi' : ($payment->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if($payment->status === 'pending')
                                    <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST" class="inline-block mr-2">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-green-600 hover:text-green-800 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition">
                                            Konfirmasi
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                                Tidak ada pembayaran ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
            {{ $payments->links() }}
        </div>
    </div>
</x-admin-layout>
