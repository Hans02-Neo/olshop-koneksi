<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Addresses') }}
            </h2>
            <a href="{{ route('addresses.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                {{ __('Add New Address') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-4 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse ($addresses as $address)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border {{ $address->is_default ? 'border-indigo-500 ring-1 ring-indigo-500' : 'border-gray-200' }}">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">{{ $address->label }}</span>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $address->recipient_name }}</h3>
                                </div>
                                @if ($address->is_default)
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase">Default</span>
                                @endif
                            </div>
                            
                            <p class="text-sm text-gray-600 mb-1">{{ $address->phone }}</p>
                            <p class="text-sm text-gray-600">{{ $address->address_line }}</p>
                            <p class="text-sm text-gray-600">{{ $address->subdistrict }}, {{ $address->district }}</p>
                            <p class="text-sm text-gray-600">{{ $address->city }}, {{ $address->province }}, {{ $address->postal_code }}</p>

                            <div class="mt-6 flex justify-end space-x-4 border-t pt-4">
                                <a href="{{ route('addresses.edit', $address) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900 transition">Edit Address</a>
                                <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-900 transition">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center border border-gray-100">
                        <p class="text-gray-500 text-lg">You haven't added any addresses yet.</p>
                        <a href="{{ route('addresses.create') }}" class="mt-4 inline-block text-indigo-600 font-bold hover:underline">Add your first address</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
