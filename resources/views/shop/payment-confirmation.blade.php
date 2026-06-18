<x-shop-layout>
    {{-- Midtrans Snap JS --}}
    @push('scripts')
        @if(config('services.midtrans.is_production'))
            <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        @else
            <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        @endif
    @endpush

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">Pembayaran Pesanan</h1>
            <p class="text-gray-500 mt-2 text-sm">Selesaikan pembayaran untuk memproses pesanan Anda</p>
        </div>

        {{-- Order Info Card --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-6">
            {{-- Order number + amount --}}
            <div class="flex justify-between items-center p-6 border-b border-gray-50">
                <div>
                    <p class="section-label mb-1">Nomor Pesanan</p>
                    <p class="text-xl font-bold text-gray-900 font-mono">{{ $order->order_number }}</p>
                </div>
                <div class="text-right">
                    <p class="section-label mb-1">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="p-8 text-center bg-gray-50/50">
                @if ($isDummy)
                    <div class="mb-6 p-5 bg-amber-50 border border-amber-200 rounded-2xl text-amber-900 text-left">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <p class="font-bold text-sm">Integrasi Midtrans Belum Siap / Error</p>
                                <p class="text-xs text-amber-700 mt-1">Gagal menghubungi Midtrans API: {{ $errorMessage }}</p>
                            </div>
                        </div>
                        <div class="mt-4 border-t border-amber-200/60 pt-4">
                            <form action="{{ route('payments.simulate', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-4 rounded-xl transition text-sm flex items-center justify-center gap-2 shadow-sm shadow-amber-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Simulasikan Pembayaran Berhasil (Bypass)
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <p class="text-gray-600 mb-6">Klik tombol di bawah ini untuk memilih metode pembayaran Anda dan menyelesaikan transaksi.</p>
                    
                    <button id="pay-button" class="btn-primary py-4 px-8 text-lg font-bold w-full sm:w-auto inline-flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Bayar Sekarang
                    </button>
                @endif
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('orders.show', $order) }}"
               class="text-sm font-medium text-gray-400 hover:text-indigo-600 transition underline underline-offset-2">
                Nanti saja, cek status pesanan
            </a>
        </div>
    </div>

    @if(!$isDummy)
    @push('scripts')
        <script>
            document.getElementById('pay-button').onclick = function(){
                snap.pay('{{ $snapToken }}', {
                    onSuccess: function(result){
                        // Pembayaran sukses
                        window.location.href = "{{ route('orders.show', $order) }}";
                    },
                    onPending: function(result){
                        // Pembayaran tertunda / butuh aksi user di tempat lain
                        window.location.href = "{{ route('orders.show', $order) }}";
                    },
                    onError: function(result){
                        // Gagal memproses
                        alert("Pembayaran gagal!");
                    },
                    onClose: function(){
                        // Popup ditutup sebelum selesai
                        console.log('User closed the popup without finishing the payment');
                    }
                });
            };
        </script>
    @endpush
    @endif
</x-shop-layout>
