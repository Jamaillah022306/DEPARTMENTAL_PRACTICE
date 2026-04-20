<?php

namespace App\Http\Controllers;

use App\Models\RiceItem;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRiceItems = RiceItem::count();
        $totalOrders    = Order::count();
        $totalPaid      = Payment::where('status', 'Paid')->sum('amount_paid');
        $totalUnpaid    = Payment::where('status', 'Unpaid')->sum('amount_paid');

        return view('dashboard', compact(
            'totalRiceItems', 'totalOrders', 'totalPaid', 'totalUnpaid'
        ));
    }
}
