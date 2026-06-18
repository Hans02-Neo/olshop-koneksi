<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI Metrics
        $totalRevenue = Payment::where('status', 'confirmed')->sum('amount');

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();

        $pendingPayments = Payment::where('status', 'pending')->count();

        $totalCustomers = User::whereHas('roles', fn($q) => $q->where('slug', 'customer'))->count();

        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->count();

        $outOfStockProducts = Product::where('is_active', true)
            ->where('stock_quantity', 0)
            ->count();

        // Recent Orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get();

        // Low Stock Products
        $lowStockList = Product::with('category')
            ->where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->take(8)
            ->get();

        // Revenue this month
        $revenueThisMonth = Payment::where('status', 'confirmed')
            ->whereMonth('confirmed_at', now()->month)
            ->whereYear('confirmed_at', now()->year)
            ->sum('amount');

        // Revenue last month
        $revenueLastMonth = Payment::where('status', 'confirmed')
            ->whereMonth('confirmed_at', now()->subMonth()->month)
            ->whereYear('confirmed_at', now()->subMonth()->year)
            ->sum('amount');

        // Orders this month
        $ordersThisMonth = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'pendingPayments',
            'totalCustomers',
            'lowStockProducts',
            'outOfStockProducts',
            'recentOrders',
            'lowStockList',
            'revenueThisMonth',
            'revenueLastMonth',
            'ordersThisMonth'
        ));
    }
}
