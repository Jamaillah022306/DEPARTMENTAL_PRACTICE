@extends('layouts.app')
@section('title', 'New Order')

@section('content')
<div class="page-header">
    <h1>📦 Create New Order</h1>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Back to Orders</a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
        @csrf

        <div class="form-group">
            <label for="rice_item_id">Select Rice Item <span class="required">*</span></label>
            <select id="rice_item_id" name="rice_item_id" required onchange="updatePrice()">
                <option value="">-- Choose a rice item --</option>
                @foreach($riceItems as $item)
                    <option value="{{ $item->id }}"
                            data-price="{{ $item->price_per_kg }}"
                            data-stock="{{ $item->stock_quantity }}"
                            {{ old('rice_item_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }} — ₱{{ number_format($item->price_per_kg, 2) }}/kg
                        (Stock: {{ $item->stock_quantity }} kg)
                    </option>
                @endforeach
            </select>
            @error('rice_item_id')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantity_kg">Quantity (kg) <span class="required">*</span></label>
                <input type="number" id="quantity_kg" name="quantity_kg"
                       value="{{ old('quantity_kg') }}" required
                       min="0.1" step="0.1" placeholder="0.0"
                       oninput="computeTotal()">
                @error('quantity_kg')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Price per kg</label>
                <input type="text" id="display_price" readonly placeholder="Select rice first" class="readonly-input">
            </div>
        </div>

        {{-- Total Amount Preview --}}
        <div class="total-preview">
            <span>Total Amount:</span>
            <strong id="total_display">₱0.00</strong>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">📦 Place Order</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    function updatePrice() {
        const select = document.getElementById('rice_item_id');
        const option = select.options[select.selectedIndex];
        const price  = option.dataset.price || 0;
        document.getElementById('display_price').value = price ? '₱' + parseFloat(price).toFixed(2) : '';
        computeTotal();
    }

    function computeTotal() {
        const select = document.getElementById('rice_item_id');
        const option = select.options[select.selectedIndex];
        const price  = parseFloat(option.dataset.price) || 0;
        const qty    = parseFloat(document.getElementById('quantity_kg').value) || 0;
        const total  = price * qty;
        document.getElementById('total_display').textContent = '₱' + total.toFixed(2);
    }
</script>
@endsection
