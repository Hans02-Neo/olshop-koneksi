<?php

namespace App\Services;

use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressService
{
    public function getUserAddresses()
    {
        return Auth::user()->addresses()->latest()->get();
    }

    public function createAddress(array $data)
    {
        if (isset($data['is_default']) && $data['is_default']) {
            $this->resetDefaultAddress();
        }

        return Auth::user()->addresses()->create($data);
    }

    public function updateAddress(Address $address, array $data)
    {
        if (isset($data['is_default']) && $data['is_default']) {
            $this->resetDefaultAddress();
        }

        $address->update($data);
        return $address;
    }

    public function deleteAddress(Address $address)
    {
        return $address->delete();
    }

    protected function resetDefaultAddress()
    {
        Auth::user()->addresses()->update(['is_default' => false]);
    }

    public function getDefaultAddress()
    {
        return Auth::user()->addresses()->where('is_default', true)->first();
    }
}
