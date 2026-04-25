<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\RiceItem;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRiceItems = RiceItem::count();
        $totalOrders    = Order::count();
        $totalPaid   = Order::whereHas('payment', fn($q) => $q->where('status', 'Paid'))->sum('total_amount') ?? 0;
        $totalUnpaid = Order::whereHas('payment', fn($q) => $q->where('status', 'Unpaid'))->sum('total_amount') ?? 0;

        // 5 most recent orders with their rice item & payment
        $recentOrders = Order::with(['riceItem', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        // All rice items for stock levels panel
        $riceItems = RiceItem::orderBy('stock_quantity', 'asc')->get();

        // Items with stock <= 10 kg for the alert banner
        $lowStockItems = RiceItem::where('stock_quantity', '<=', 10)->get();

        return view('dashboard', compact(
            'totalRiceItems',
            'totalOrders',
            'totalPaid',
            'totalUnpaid',
            'recentOrders',
            'riceItems',
            'lowStockItems',
        ));
    }
}