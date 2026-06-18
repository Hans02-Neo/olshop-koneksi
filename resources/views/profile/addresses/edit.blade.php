<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Address') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('addresses.update', $address) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <div>
                                <x-input-label for="label" :value="__('Address Label')" />
                                <x-text-input id="label" class="block mt-1 w-full" type="text" name="label" :value="old('label', $address->label)" required autofocus />
                                <x-input-error :messages="$errors->get('label')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="recipient_name" :value="__('Recipient Name')" />
                                    <x-text-input id="recipient_name" class="block mt-1 w-full" type="text" name="recipient_name" :value="old('recipient_name', $address->recipient_name)" required />
                                    <x-input-error :messages="$errors->get('recipient_name')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="phone" :value="__('Phone Number')" />
                                    <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone', $address->phone)" required />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="province_id" :value="__('Province')" />
                                    <select id="province_id" name="province_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="">-- Select Province --</option>
                                    </select>
                                    <input type="hidden" id="province_name" name="province" value="{{ old('province', $address->province) }}">
                                    <x-input-error :messages="$errors->get('province_id')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="city_id" :value="__('City')" />
                                    <select id="city_id" name="city_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required disabled>
                                        <option value="">-- Select City --</option>
                                    </select>
                                    <input type="hidden" id="city_name" name="city" value="{{ old('city', $address->city) }}">
                                    <x-input-error :messages="$errors->get('city_id')" class="mt-2" />
                                </div>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const provinceSelect = document.getElementById('province_id');
                                    const citySelect = document.getElementById('city_id');
                                    const provinceNameInput = document.getElementById('province_name');
                                    const cityNameInput = document.getElementById('city_name');
                                    
                                    const oldProvinceId = "{{ old('province_id', $address->province_id) }}";
                                    const oldCityId = "{{ old('city_id', $address->city_id) }}";

                                    // Fetch Provinces
                                    fetch('{{ route('regions.provinces') }}')
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data && data.length > 0) {
                                                data.forEach(province => {
                                                    const option = document.createElement('option');
                                                    option.value = province.province_id;
                                                    option.textContent = province.province;
                                                    if (oldProvinceId == province.province_id) {
                                                        option.selected = true;
                                                    }
                                                    provinceSelect.appendChild(option);
                                                });
                                                
                                                if (oldProvinceId) {
                                                    fetchCities(oldProvinceId, oldCityId);
                                                }
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error fetching provinces:', error);
                                        });

                                    // On Province Change
                                    provinceSelect.addEventListener('change', function () {
                                        const selectedOption = this.options[this.selectedIndex];
                                        if (selectedOption.value) {
                                            provinceNameInput.value = selectedOption.textContent;
                                            fetchCities(selectedOption.value);
                                        } else {
                                            provinceNameInput.value = '';
                                            citySelect.innerHTML = '<option value="">-- Select City --</option>';
                                            citySelect.disabled = true;
                                            cityNameInput.value = '';
                                        }
                                    });

                                    // On City Change
                                    citySelect.addEventListener('change', function () {
                                        const selectedOption = this.options[this.selectedIndex];
                                        if (selectedOption.value) {
                                            cityNameInput.value = selectedOption.textContent;
                                        } else {
                                            cityNameInput.value = '';
                                        }
                                    });

                                    function fetchCities(provinceId, selectedCityId = null) {
                                        citySelect.disabled = true;
                                        citySelect.innerHTML = '<option value="">Loading...</option>';
                                        
                                        fetch(`{{ route('regions.cities') }}?province_id=${provinceId}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                citySelect.innerHTML = '<option value="">-- Select City --</option>';
                                                if (data && data.length > 0) {
                                                    data.forEach(city => {
                                                        const option = document.createElement('option');
                                                        option.value = city.city_id;
                                                        const cityName = city.type === 'Kabupaten' ? `Kabupaten ${city.city_name}` : `Kota ${city.city_name}`;
                                                        option.textContent = cityName;
                                                        if (selectedCityId == city.city_id) {
                                                            option.selected = true;
                                                            cityNameInput.value = cityName;
                                                        }
                                                        citySelect.appendChild(option);
                                                    });
                                                    citySelect.disabled = false;
                                                }
                                            })
                                            .catch(error => {
                                                console.error('Error fetching cities:', error);
                                                citySelect.innerHTML = '<option value="">Error loading cities</option>';
                                            });
                                    }
                                });
                            </script>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <x-input-label for="district" :value="__('District')" />
                                    <x-text-input id="district" class="block mt-1 w-full" type="text" name="district" :value="old('district', $address->district)" required />
                                    <x-input-error :messages="$errors->get('district')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="subdistrict" :value="__('Sub-district')" />
                                    <x-text-input id="subdistrict" class="block mt-1 w-full" type="text" name="subdistrict" :value="old('subdistrict', $address->subdistrict)" required />
                                    <x-input-error :messages="$errors->get('subdistrict')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="postal_code" :value="__('Postal Code')" />
                                    <x-text-input id="postal_code" class="block mt-1 w-full" type="text" name="postal_code" :value="old('postal_code', $address->postal_code)" required />
                                    <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="address_line" :value="__('Full Address')" />
                                <textarea id="address_line" name="address_line" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('address_line', $address->address_line) }}</textarea>
                                <x-input-error :messages="$errors->get('address_line')" class="mt-2" />
                            </div>

                            <div class="flex items-center">
                                <input id="is_default" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="is_default" value="1" {{ old('is_default', $address->is_default) ? 'checked' : '' }}>
                                <label for="is_default" class="ml-2 text-sm text-gray-600">{{ __('Set as default address') }}</label>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6 pt-6 border-t">
                            <a href="{{ route('addresses.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900 underline">Cancel</a>
                            <x-primary-button>
                                {{ __('Update Address') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
