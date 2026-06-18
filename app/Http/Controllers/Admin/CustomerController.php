<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereHas('roles', fn($q) => $q->where('slug', 'customer'))
            ->withCount('orders')
            ->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $customers = $query->paginate(15)->appends($request->query());

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $user)
    {
        $user->load(['orders.payment', 'addresses']);
        $totalSpent = $user->orders()->whereHas('payment', fn($q) => $q->where('status', 'confirmed'))->sum('total_amount');

        return view('admin.customers.show', compact('user', 'totalSpent'));
    }
}
