<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order Details: {{ $order->order_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order Items -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-6">Items Purchased</h3>
                            <div class="space-y-4">
                                @foreach ($order->items as $item)
                                    <div class="flex items-center gap-6 p-4 rounded-2xl border border-gray-50">
                                        <div class="h-20 w-20 bg-gray-50 rounded-xl overflow-hidden shrink-0 border border-gray-100">
                                            @if($item->product->getFirstMediaUrl('products'))
                                                <img src="{{ $item->product->getFirstMediaUrl('products') }}" class="h-full w-full object-cover">
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-900">{{ $item->product->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                        <p class="font-bold text-gray-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Info -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-4">Summary</h3>
                            <div class="space-y-3 pb-4 border-b border-gray-100 mb-4">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Status</span>
                                    <span class="font-bold uppercase tracking-widest text-indigo-600">{{ $order->status }}</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Placed on</span>
                                    <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center mb-6">
                                <span class="text-lg font-bold text-gray-900">Total Amount</span>
                                <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>

                            @if($order->status === 'pending' && (!$order->payment || $order->payment->status === 'rejected'))
                                <a href="{{ route('payments.confirmation', $order) }}" class="w-full bg-indigo-600 text-white font-bold py-3 px-6 rounded-full hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 flex items-center justify-center">
                                    Pay Now
                                </a>
                            @elseif($order->payment && $order->payment->status === 'pending')
                                <div class="p-3 bg-yellow-50 text-yellow-700 text-xs rounded-xl text-center font-medium">
                                    Payment under verification
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($order->shipment)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-4">Shipping Info</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Kurir</span>
                                    <span class="font-semibold uppercase">{{ $order->shipment->courier }} - {{ $order->shipment->service }}</span>
                                </div>
                                @if($order->shipment->tracking_number)
                                <div class="flex justify-between text-sm text-gray-600 mt-2 pt-2 border-t border-gray-100">
                                    <span>Nomor Resi</span>
                                    <span class="font-bold text-indigo-600">{{ $order->shipment->tracking_number }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="font-bold text-lg mb-4">Shipping Address</h3>
                            <div class="p-4 bg-gray-50 rounded-2xl">
                                <p class="text-sm text-gray-600 whitespace-pre-line">{{ $order->shipping_address }}</p>
                            </div>
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 bg-white border-b border-gray-200">
                                <h3 class="font-bold text-lg mb-2">Order Notes</h3>
                                <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="mt-8 flex justify-center">
                <a href="{{ route('orders.index') }}" class="text-indigo-600 font-bold hover:underline">← Back to My Orders</a>
            </div>
        </div>
    </div>
</x-app-layout>
