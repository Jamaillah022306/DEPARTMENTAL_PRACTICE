<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceItem;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // List all orders
    public function index()
    {
        $orders = Order::with(['riceItem', 'payment'])->latest()->paginate(10);
        $riceItems = RiceItem::where('stock_quantity', '>', 0)->get();
        return view('orders.index', compact('orders', 'riceItems'));
    }

    // Show form to create a new order
    public function create()
    {
        $riceItems = RiceItem::where('stock_quantity', '>', 0)->get();
        return view('orders.create', compact('riceItems'));
    }

    // Store a new order and create a linked Unpaid payment record
    public function store(Request $request)
    {
        $request->validate([
            'rice_item_id' => 'required|exists:rice_items,id',
            'quantity_kg'  => 'required|numeric|min:0.1',
        ]);

        $rice = RiceItem::findOrFail($request->rice_item_id);

        // Check stock
        if ($request->quantity_kg > $rice->stock_quantity) {
            return back()->withErrors(['quantity_kg' => 'Not enough stock. Available: ' . $rice->stock_quantity . ' kg']);
        }

        $total = $request->quantity_kg * $rice->price_per_kg;

        // Create the order (snapshot price)
        $order = Order::create([
            'rice_item_id' => $rice->id,
            'quantity_kg'  => $request->quantity_kg,
            'price_per_kg' => $rice->price_per_kg,
            'total_amount' => $total,
        ]);

        // Deduct stock
        $rice->decrement('stock_quantity', $request->quantity_kg);

        // Auto-create an Unpaid payment record
        Payment::create([
            'order_id'    => $order->id,
            'amount_paid' => $total,
            'status'      => 'Unpaid',
        ]);

        return redirect()->route('orders.index')
                         ->with('success', 'Order created successfully!');
    }

    // Show a single order's details
    public function show(Order $order)
    {
        $order->load(['riceItem', 'payment']);
        return view('orders.show', compact('order'));
    }
}