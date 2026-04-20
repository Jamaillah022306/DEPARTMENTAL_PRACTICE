<?php

namespace App\Http\Controllers;

use App\Models\RiceItem;
use Illuminate\Http\Request;

class RiceItemController extends Controller
{
    // List all rice items
    public function index()
    {
        $riceItems = RiceItem::latest()->paginate(10);
        return view('rice.index', compact('riceItems'));
    }

    // Show form to add a new rice item
    public function create()
    {
        return view('rice.create');
    }

    // Store a new rice item
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'price_per_kg'   => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'description'    => 'nullable|string',
        ]);

        RiceItem::create($request->all());

        return redirect()->route('rice.index')
                         ->with('success', 'Rice item added successfully!');
    }

    // Show form to edit a rice item
    public function edit(RiceItem $riceItem)
    {
        return view('rice.edit', compact('riceItem'));
    }

    // Update a rice item
    public function update(Request $request, RiceItem $riceItem)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'price_per_kg'   => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'description'    => 'nullable|string',
        ]);

        $riceItem->update($request->all());

        return redirect()->route('rice.index')
                         ->with('success', 'Rice item updated successfully!');
    }

    // Delete a rice item
    public function destroy(RiceItem $riceItem)
    {
        $riceItem->delete();
        return redirect()->route('rice.index')
                         ->with('success', 'Rice item deleted successfully!');
    }
}
