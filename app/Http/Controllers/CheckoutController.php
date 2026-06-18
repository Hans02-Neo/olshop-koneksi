<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\CartService;
use App\Services\AddressService;
use App\Services\OrderService;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $addressService;
    protected $orderService;
    protected $rajaOngkirService;

    public function __construct(
        CartService $cartService,
        AddressService $addressService,
        OrderService $orderService,
        \App\Services\RajaOngkirService $rajaOngkirService
    ) {
        $this->cartService = $cartService;
        $this->addressService = $addressService;
        $this->orderService = $orderService;
        $this->rajaOngkirService = $rajaOngkirService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $total = $this->cartService->getTotal();
        $totalWeight = $this->cartService->getTotalWeight();
        // default 1000 gram jika tidak ada berat
        if ($totalWeight <= 0) $totalWeight = 1000;

        $addresses = $this->addressService->getUserAddresses();
        $defaultAddress = $this->addressService->getDefaultAddress();

        return view('shop.checkout', compact('cart', 'total', 'totalWeight', 'addresses', 'defaultAddress'));
    }

    public function getShippingRates(Request $request)
    {
        $request->validate([
            'destination' => 'required|integer',
            'weight' => 'required|integer|min:1',
            'courier' => 'required|string|in:jne,pos,tiki',
        ]);

        // Origin diambil dari config, misal id 501 (Yogyakarta)
        $origin = config('services.rajaongkir.origin_city_id', 501);

        try {
            $costs = $this->rajaOngkirService->calculateCost(
                $origin,
                $request->destination,
                $request->weight,
                $request->courier
            );

            return response()->json($costs);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching shipping rates: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function process(Request $request)
    {
        // Pastikan cart tidak kosong
        $cart = $this->cartService->getCart();
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'shipping_courier' => 'required|string',
            'shipping_service' => 'required|string',
            'shipping_cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ], [
            'address_id.required' => 'Silakan pilih alamat pengiriman.',
            'shipping_courier.required' => 'Silakan pilih kurir pengiriman.',
            'shipping_service.required' => 'Silakan pilih layanan pengiriman.',
            'shipping_cost.required' => 'Biaya pengiriman tidak valid.',
        ]);

        // Pastikan address milik user yang sedang login
        $address = auth()->user()->addresses()->findOrFail($request->address_id);

        $shippingAddress = "{$address->recipient_name} | {$address->phone}\n{$address->address_line}\n{$address->subdistrict}, {$address->district}, {$address->city}, {$address->province}, {$address->postal_code}";

        try {
            $order = $this->orderService->placeOrder([
                'address_id'      => $address->id,
                'shipping_address' => $shippingAddress,
                'notes'           => $request->notes,
                'shipping_courier' => $request->shipping_courier,
                'shipping_service' => $request->shipping_service,
                'shipping_cost'   => $request->shipping_cost,
            ]);

            return redirect()->route('payments.confirmation', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
