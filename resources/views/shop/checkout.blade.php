<x-shop-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Header --}}
        <div class="mb-8">
            <nav class="flex items-center text-sm text-gray-400 gap-1 mb-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('cart.index') }}" class="hover:text-indigo-600 transition">Keranjang</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-gray-700 font-medium">Checkout</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
        </div>

        {{-- Progress Steps --}}
        <div class="flex items-center gap-3 mb-10">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">1</div>
                <span class="text-sm font-semibold text-indigo-600">Alamat Pengiriman</span>
            </div>
            <div class="flex-1 h-px bg-gray-200 max-w-16"></div>
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-gray-100 text-gray-400 text-xs font-bold flex items-center justify-center">2</div>
                <span class="text-sm font-medium text-gray-400">Catatan</span>
            </div>
            <div class="flex-1 h-px bg-gray-200 max-w-16"></div>
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-gray-100 text-gray-400 text-xs font-bold flex items-center justify-center">3</div>
                <span class="text-sm font-medium text-gray-400">Pengiriman</span>
            </div>
            <div class="flex-1 h-px bg-gray-200 max-w-16"></div>
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-gray-100 text-gray-400 text-xs font-bold flex items-center justify-center">4</div>
                <span class="text-sm font-medium text-gray-400">Pembayaran</span>
            </div>
        </div>

        <form action="{{ route('checkout.process') }}" method="POST" onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = 'Memproses...';">
            @csrf

            @if ($errors->any())
                <div class="mb-8 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-3xl relative shadow-sm">
                    <strong class="font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Ada kesalahan pada form:
                    </strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- Left: Shipping + Notes --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Step 1: Alamat --}}
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-3">
                            <span class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-sm font-bold">1</span>
                            Pilih Alamat Pengiriman
                        </h2>

                        @if($addresses->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($addresses as $address)
                                    <label class="relative block cursor-pointer group">
                                        <input type="radio" name="address_id" value="{{ $address->id }}"
                                               data-city-id="{{ $address->city_id }}"
                                               class="peer sr-only address-radio"
                                               {{ (old('address_id', $defaultAddress ? $defaultAddress->id : null) == $address->id) ? 'checked' : '' }}
                                               required>
                                        <div class="p-4 rounded-2xl border-2 border-gray-100
                                                    peer-checked:border-indigo-500 peer-checked:bg-indigo-50/60
                                                    group-hover:border-indigo-200 transition-all duration-150 address-card">
                                            {{-- Label row --}}
                                            <div class="flex justify-between items-start mb-2.5">
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                                                    {{ $address->label }}
                                                </span>
                                                <div class="hidden peer-checked:block check-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <p class="font-bold text-gray-900 text-sm">{{ $address->recipient_name }}</p>
                                            <p class="text-gray-500 text-xs">{{ $address->phone }}</p>
                                            <p class="text-gray-500 text-xs mt-2 leading-relaxed">
                                                {{ $address->address_line }}, {{ $address->subdistrict }}, {{ $address->district }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                                            </p>
                                            @if($address->is_default)
                                                <span class="mt-2 inline-block text-[10px] font-bold uppercase text-indigo-600 bg-indigo-100 px-2 py-0.5 rounded-full">Default</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <div class="mt-5">
                                <a href="{{ route('addresses.create') }}"
                                   class="inline-flex items-center gap-1.5 text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Tambah Alamat Baru
                                </a>
                            </div>
                        @else
                            <div class="text-center py-10 border-2 border-dashed border-gray-200 rounded-3xl">
                                <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <p class="text-gray-500 mb-4 text-sm">Anda belum memiliki alamat tersimpan.</p>
                                <a href="{{ route('addresses.create') }}" class="btn-primary text-sm px-6 py-2.5">
                                    Tambah Alamat Pertama
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- Step 2: Catatan --}}
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-3">
                            <span class="w-8 h-8 bg-gray-100 text-gray-500 rounded-full flex items-center justify-center text-sm font-bold">2</span>
                            Catatan Pesanan
                            <span class="text-sm font-normal text-gray-400">(Opsional)</span>
                        </h2>
                        <textarea name="notes" rows="3"
                                  class="input resize-none rounded-2xl"
                                  placeholder="Contoh: Tolong dikemas dengan hati-hati, produk fragile."></textarea>
                    </div>
                    </div>

                    {{-- Step 3: Pengiriman --}}
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-3">
                            <span class="w-8 h-8 bg-gray-100 text-gray-500 rounded-full flex items-center justify-center text-sm font-bold">3</span>
                            Pilih Kurir Pengiriman
                        </h2>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kurir</label>
                            <select id="courier_select" class="input rounded-2xl block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">-- Pilih Kurir --</option>
                                <option value="jne">JNE</option>
                                <option value="pos">POS Indonesia</option>
                                <option value="tiki">TIKI</option>
                            </select>
                        </div>

                        <div id="shipping_services_container" class="space-y-3 hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Layanan</label>
                            <div id="shipping_services_list" class="space-y-3">
                                <!-- Services will be populated here -->
                            </div>
                        </div>
                        
                        <div id="shipping_loading" class="hidden text-sm text-gray-500 py-3">Memuat opsi pengiriman...</div>
                        
                        <!-- Hidden inputs for form submission -->
                        <input type="hidden" id="shipping_courier" name="shipping_courier" required>
                        <input type="hidden" id="shipping_service" name="shipping_service" required>
                        <input type="hidden" id="shipping_cost" name="shipping_cost" required>
                    </div>
                </div>

                {{-- Right: Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-white p-7 rounded-3xl border border-gray-100 shadow-md sticky top-24">
                        <h2 class="text-lg font-bold text-gray-900 mb-5">Ringkasan Pesanan</h2>

                        {{-- Items list --}}
                        <div class="space-y-3 max-h-56 overflow-y-auto pr-1 mb-5">
                            @foreach($cart as $item)
                                <div class="flex items-center gap-3">
                                    <div class="h-11 w-11 bg-gray-50 rounded-xl overflow-hidden shrink-0 border border-gray-100">
                                        @if($item['image'])
                                            <img src="{{ $item['image'] }}" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-gray-900 truncate">{{ $item['name'] }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $item['quantity'] }} × Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                    </div>
                                    <p class="text-xs font-bold text-gray-900 shrink-0">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Totals --}}
                        <div class="space-y-2.5 pt-4 border-t border-gray-100 mb-6">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span id="shipping_cost_display" class="font-bold text-gray-900">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                                <span class="font-bold text-gray-900">Total</span>
                                <span id="grand_total_display" class="text-2xl font-bold text-indigo-600" data-subtotal="{{ $total }}">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 font-bold py-4 px-6 rounded-full transition-all duration-150
                                       {{ $addresses->count() == 0
                                           ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                                           : 'bg-indigo-600 text-white hover:bg-indigo-700 active:scale-95 shadow-lg shadow-indigo-200' }}"
                                {{ $addresses->count() == 0 ? 'disabled' : '' }}>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Buat Pesanan
                        </button>
                        @if($addresses->count() == 0)
                            <p class="text-center text-xs text-red-500 mt-2">Tambah alamat dulu untuk melanjutkan.</p>
                        @endif
                        <p class="mt-3 text-[10px] text-gray-400 text-center uppercase tracking-widest">Checkout aman & terenkripsi</p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <style>
        /* Fallback for Tailwind peer-checked if not compiled */
        .address-radio:checked + div,
        .service-radio:checked + div {
            border-color: #6366f1 !important;
            background-color: rgba(238, 242, 255, 0.6) !important;
        }
        .address-radio:checked + div .check-icon,
        .service-radio:checked + div .check-icon {
            display: block !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const addressRadios = document.querySelectorAll('.address-radio');
            const courierSelect = document.getElementById('courier_select');
            const servicesContainer = document.getElementById('shipping_services_container');
            const servicesList = document.getElementById('shipping_services_list');
            const loadingIndicator = document.getElementById('shipping_loading');
            
            const shippingCourierInput = document.getElementById('shipping_courier');
            const shippingServiceInput = document.getElementById('shipping_service');
            const shippingCostInput = document.getElementById('shipping_cost');
            
            const shippingCostDisplay = document.getElementById('shipping_cost_display');
            const grandTotalDisplay = document.getElementById('grand_total_display');
            
            const subtotal = parseInt(grandTotalDisplay.dataset.subtotal);
            const totalWeight = {{ $totalWeight ?? 1000 }};
            
            let selectedCityId = null;

            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
            }

            function updateGrandTotal(shippingCost) {
                const grandTotal = subtotal + parseInt(shippingCost);
                shippingCostDisplay.textContent = formatRupiah(shippingCost);
                grandTotalDisplay.textContent = formatRupiah(grandTotal);
                shippingCostInput.value = shippingCost;
            }

            function fetchShippingRates() {
                const courier = courierSelect.value;
                if (!selectedCityId || !courier) {
                    servicesContainer.classList.add('hidden');
                    return;
                }

                loadingIndicator.classList.remove('hidden');
                servicesContainer.classList.add('hidden');
                servicesList.innerHTML = '';
                
                // Reset shipping selection
                shippingServiceInput.value = '';
                updateGrandTotal(0);

                fetch(`{{ route('checkout.shipping-rates') }}?destination=${selectedCityId}&weight=${totalWeight}&courier=${courier}`)
                    .then(response => response.json())
                    .then(data => {
                        loadingIndicator.classList.add('hidden');
                        
                        if (data && data.length > 0 && data[0].costs.length > 0) {
                            shippingCourierInput.value = courier;
                            
                            data[0].costs.forEach((cost, index) => {
                                const costValue = cost.cost[0].value;
                                const etd = cost.cost[0].etd;
                                const serviceId = `service_${index}`;
                                
                                const serviceHtml = `
                                    <label class="relative block cursor-pointer group">
                                        <input type="radio" name="service_option" value="${cost.service}" 
                                               data-cost="${costValue}" 
                                               class="peer sr-only service-radio" required>
                                        <div class="p-4 rounded-2xl border-2 border-gray-100 
                                                    peer-checked:border-indigo-500 peer-checked:bg-indigo-50/60
                                                    group-hover:border-indigo-200 transition-all duration-150 flex justify-between items-center">
                                            <div>
                                                <p class="font-bold text-gray-900">${cost.service}</p>
                                                <p class="text-gray-500 text-xs">${cost.description} (Estimasi: ${etd} hari)</p>
                                            </div>
                                            <div class="font-bold text-indigo-600">
                                                ${formatRupiah(costValue)}
                                            </div>
                                        </div>
                                    </label>
                                `;
                                servicesList.insertAdjacentHTML('beforeend', serviceHtml);
                            });
                            
                            servicesContainer.classList.remove('hidden');
                            
                            // Attach event listeners to new radio buttons
                            document.querySelectorAll('.service-radio').forEach(radio => {
                                radio.addEventListener('change', function() {
                                    shippingServiceInput.value = this.value;
                                    updateGrandTotal(this.dataset.cost);
                                });
                            });
                        } else {
                            servicesList.innerHTML = '<p class="text-sm text-red-500">Tidak ada layanan pengiriman yang tersedia untuk rute ini.</p>';
                            servicesContainer.classList.remove('hidden');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching shipping rates:', error);
                        loadingIndicator.classList.add('hidden');
                        servicesList.innerHTML = '<p class="text-sm text-red-500">Terjadi kesalahan saat mengambil tarif pengiriman.</p>';
                        servicesContainer.classList.remove('hidden');
                    });
            }

            // Listen for address change
            addressRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    selectedCityId = this.dataset.cityId;
                    fetchShippingRates();
                });
                
                // Initialize if checked
                if (radio.checked) {
                    selectedCityId = radio.dataset.cityId;
                }
            });

            // Listen for courier change
            courierSelect.addEventListener('change', fetchShippingRates);
            
            // Initial fetch if we have defaults
            if (selectedCityId && courierSelect.value) {
                fetchShippingRates();
            }
        });
    </script>
    @endpush
</x-shop-layout>
