<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\AddressService;
use App\Models\Address;

class AddressController extends Controller
{
    protected $addressService;

    public function __construct(AddressService $addressService)
    {
        $this->addressService = $addressService;
    }

    public function index()
    {
        $addresses = $this->addressService->getUserAddresses();
        return view('profile.addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('profile.addresses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'province' => 'required|string|max:255',
            'province_id' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'city_id' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'subdistrict' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'address_line' => 'required|string',
            'is_default' => 'boolean',
        ]);

        $this->addressService->createAddress($validated);

        return redirect()->route('addresses.index')->with('success', 'Address added successfully!');
    }

    public function edit(Address $address)
    {
        $this->authorize('update', $address);
        return view('profile.addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        $this->authorize('update', $address);

        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'province' => 'required|string|max:255',
            'province_id' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'city_id' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'subdistrict' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'address_line' => 'required|string',
            'is_default' => 'boolean',
        ]);

        $this->addressService->updateAddress($address, $validated);

        return redirect()->route('addresses.index')->with('success', 'Address updated successfully!');
    }

    public function destroy(Address $address)
    {
        $this->authorize('delete', $address);
        $this->addressService->deleteAddress($address);

        return redirect()->route('addresses.index')->with('success', 'Address deleted successfully!');
    }
}
