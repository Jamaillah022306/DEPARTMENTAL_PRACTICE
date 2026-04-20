@extends('layouts.app')
@section('title', 'Order Details')

@section('content')
<div class="page-header">
    <h1>📦 Order Details — #{{ $order->id }}</h1>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">← Back to Orders</a>
</div>

<div class="detail-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span class="detail-label">Order Number</span>
            <span class="detail-value">#{{ $order->id }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Rice Name</span>
            <span class="detail-value">{{ $order->riceItem->name ?? 'N/A' }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Quantity</span>
            <span class="detail-value">{{ $order->quantity_kg }} kg</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Price per kg</span>
            <span class="detail-value">₱{{ number_format($order->price_per_kg, 2) }}</span>
        </div>
        <div class="detail-item highlight">
            <span class="detail-label">Total Amount</span>
            <span class="detail-value large">₱{{ number_format($order->total_amount, 2) }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Order Date</span>
            <span class="detail-value">{{ $order->created_at->format('F d, Y h:i A') }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Payment Status</span>
            <span class="detail-value">
                @if($order->payment)
                    <span class="badge {{ $order->payment->status === 'Paid' ? 'badge-green' : 'badge-red' }}">
                        {{ $order->payment->status }}
                    </span>
                    @if($order->payment->paid_at)
                        <small>(Paid on {{ $order->payment->paid_at->format('M d, Y') }})</small>
                    @endif
                @else
                    <span class="badge badge-gray">No payment record</span>
                @endif
            </span>
        </div>
    </div>

    @if($order->payment)
    <div class="form-actions" style="margin-top:1.5rem">
        @if($order->payment->status === 'Unpaid')
            <form method="POST" action="{{ route('payments.markPaid', $order->payment) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-success">✅ Mark as Paid</button>
            </form>
        @else
            <form method="POST" action="{{ route('payments.markUnpaid', $order->payment) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-warning">↩ Mark as Unpaid</button>
            </form>
        @endif
    </div>
    @endif
</div>
@endsection
