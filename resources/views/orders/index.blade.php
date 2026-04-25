@extends('layouts.app')
@section('title', 'Orders')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: .75rem;
    }
    .page-header h1 { font-size: 1.6rem; color: #000; }

    .btn-add {
        background: #2e7d32;
        color: #fff;
        padding: .35rem .85rem;
        border-radius: 6px;
        font-size: .82rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: opacity .15s, transform .1s;
        text-decoration: none;
    }
    .table-wrapper {
        background: white;
        border-radius: 12px;
        box-shadow: var(--shadow);
        overflow-x: auto;
        margin-bottom: 1rem;
    }
    .data-table { width: 100%; border-collapse: collapse; font-size: .92rem; }
    .data-table thead { background: black; color: #fff; }
    .data-table th { padding: .85rem 1rem; text-align: left; font-weight: 600; white-space: nowrap; }
    .data-table td { padding: .8rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .action-btns { display: flex; gap: .4rem; align-items: center; }
    .action-btns .btn {
        display: inline-flex; align-items: center;
        padding: .3rem .75rem; font-size: .8rem; border-radius: 6px;
        font-weight: 500; white-space: nowrap; border: none; cursor: pointer;
        transition: opacity .15s, transform .1s; text-decoration: none;
    }
    .action-btns .btn-info { background: #0277bd; color: #fff; }

    /* ── Modal ── */
    .modal-backdrop {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.5); z-index: 999;
        align-items: center; justify-content: center;
    }
    .modal-backdrop.active { display: flex; }

    .modal-box {
        background: #fff; border-radius: 16px;
        padding: 2rem; width: 100%; max-width: 500px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.18);
        animation: modalIn .2s ease;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: translateY(-20px) scale(.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
        display: flex; justify-content: space-between;
        align-items: center; margin-bottom: 1.5rem;
        padding-bottom: 1rem; border-bottom: 1px solid #eee;
    }
    .modal-header h2 { font-size: 1.2rem; font-weight: 700; color: #111; }
    .modal-close {
        background: #f3f4f6; border: none; border-radius: 50%;
        width: 30px; height: 30px; font-size: 1rem;
        cursor: pointer; color: #555; display: flex;
        align-items: center; justify-content: center;
        transition: background .15s;
    }
    .modal-close:hover { background: #e5e7eb; color: #111; }

    .modal-form-group { margin-bottom: 1rem; }
    .modal-form-group label {
        display: block; font-size: .82rem; font-weight: 600;
        color: #444; margin-bottom: .35rem;
    }
    .modal-form-group .required { color: #c62828; }
    .modal-form-group input,
    .modal-form-group select {
        width: 100%; padding: .6rem .9rem;
        border: 1.5px solid #dde3ea; border-radius: 8px;
        font-size: .92rem; background: #fafafa;
        transition: border-color .15s, box-shadow .15s;
        font-family: inherit; box-sizing: border-box;
    }
    .modal-form-group input:focus,
    .modal-form-group select:focus {
        border-color: #2e7d32; outline: none; background: #fff;
        box-shadow: 0 0 0 3px rgba(46,125,50,.12);
    }
    .modal-form-group .readonly-input {
        background: #f0f0f0 !important; cursor: not-allowed; color: #555;
    }
    .modal-form-group .field-error { color: #c62828; font-size: .78rem; margin-top: .25rem; display: block; }

    .modal-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    .modal-total-preview {
        background: #e8f5e9;
        border-radius: 8px;
        padding: .85rem 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        font-size: .95rem;
    }
    .modal-total-preview strong { font-size: 1.2rem; color: #2e7d32; }

    .modal-actions {
        display: flex; gap: .75rem; margin-top: 1.5rem;
        padding-top: 1rem; border-top: 1px solid #eee;
    }
    .modal-actions .btn-save {
        flex: 1; background: #2e7d32; color: #fff;
        border: none; padding: .65rem 1rem; border-radius: 8px;
        font-size: .92rem; font-weight: 600; cursor: pointer;
        transition: background .15s;
    }
    .modal-actions .btn-save:hover { background: #1b5e20; }
    .modal-actions .btn-cancel {
        flex: 1; background: #f3f4f6; color: #444;
        border: none; padding: .65rem 1rem; border-radius: 8px;
        font-size: .92rem; font-weight: 600; cursor: pointer;
        transition: background .15s;
    }
    .modal-actions .btn-cancel:hover { background: #e5e7eb; }
</style>

<div class="page-header">
    <h1>Order Management</h1>
    <button onclick="openModal()" class="btn-add">+ New Order</button>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Rice Name</th>
                <th>Quantity (kg)</th>
                <th>Price / kg</th>
                <th>Total Amount</th>
                <th>Payment Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><strong>#{{ $order->id }}</strong></td>
                <td>{{ $order->riceItem->name ?? 'N/A' }}</td>
                <td>{{ $order->quantity_kg }} kg</td>
                <td>₱{{ number_format($order->price_per_kg, 2) }}</td>
                <td><strong>₱{{ number_format($order->total_amount, 2) }}</strong></td>
                <td>
                    @if($order->payment)
                        <span class="badge {{ $order->payment->status === 'Paid' ? 'badge-green' : 'badge-red' }}">
                            {{ $order->payment->status }}
                        </span>
                    @else
                        <span class="badge badge-gray">No Record</span>
                    @endif
                </td>
                <td>{{ $order->created_at->format('M d, Y') }}</td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-info">View</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">No orders yet. <a href="#" onclick="openModal()">
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $orders->links() }}

{{-- New Order Modal --}}
<div id="newOrderModal" class="modal-backdrop" onclick="handleBackdropClick(event)">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Create New Order</h2>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <form method="POST" action="{{ route('orders.store') }}">
            @csrf

            <div class="modal-form-group">
                <label>Select Rice Item <span class="required">*</span></label>
                <select name="rice_item_id" required onchange="updatePrice(this)">
                    <option value="">-- Choose a rice item --</option>
                    @foreach($riceItems as $item)
                        <option value="{{ $item->id }}"
                                data-price="{{ $item->price_per_kg }}"
                                data-stock="{{ $item->stock_quantity }}"
                                {{ old('rice_item_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
                @error('rice_item_id')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label>Quantity (kg) <span class="required">*</span></label>
                    <input type="number" name="quantity_kg" id="modal_qty"
                           value="{{ old('quantity_kg') }}" required
                           min="0.1" step="0.1" placeholder="0.0"
                           oninput="computeTotal()">
                    @error('quantity_kg')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="modal-form-group">
                    <label>Price per kg</label>
                    <input type="text" id="modal_display_price" readonly
                           placeholder="Select rice first" class="readonly-input">
                </div>
            </div>

            <div class="modal-total-preview">
                <span>Total Amount:</span>
                <strong id="modal_total_display">₱0.00</strong>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Place Order</button>
                <button type="button" onclick="closeModal()" class="btn-cancel">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('newOrderModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('newOrderModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    function handleBackdropClick(e) {
        if (e.target === document.getElementById('newOrderModal')) closeModal();
    }

    function updatePrice(select) {
        const option = select.options[select.selectedIndex];
        const price  = option.dataset.price || 0;
        document.getElementById('modal_display_price').value = price ? '₱' + parseFloat(price).toFixed(2) : '';
        computeTotal();
    }

    function computeTotal() {
        const select = document.querySelector('[name="rice_item_id"]');
        const option = select.options[select.selectedIndex];
        const price  = parseFloat(option.dataset.price) || 0;
        const qty    = parseFloat(document.getElementById('modal_qty').value) || 0;
        document.getElementById('modal_total_display').textContent = '₱' + (price * qty).toFixed(2);
    }

    @if($errors->any())
        openModal();
    @endif
</script>

@endsection