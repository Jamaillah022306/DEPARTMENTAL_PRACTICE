@extends('layouts.app')
@section('title', 'Order Details')

@section('content')
<style>
    .od-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
        text-decoration: none;
        margin-bottom: 20px;
        transition: color 0.15s;
    }
    .od-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .od-title {
        font-size: 22px;
        font-weight: 600;
        color: #111827;
        margin: 0 0 3px;
    }
    .od-subtitle {
        font-size: 12.5px;
        color: #9ca3af;
        margin: 0;
    }

    .od-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 500;
        padding: 5px 13px;
        border-radius: 20px;
    }
    .od-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .badge-unpaid  { background: #FAECE7; color: #993C1D; border: 0.5px solid #F0997B; }
    .badge-unpaid  .od-badge-dot { background: #D85A30; }
    .badge-paid    { background: #EAF3DE; color: #3B6D11; border: 0.5px solid #97C459; }
    .badge-paid    .od-badge-dot { background: #639922; }
    .badge-none    { background: #F3F4F6; color: #6b7280; border: 0.5px solid #d1d5db; }
    .badge-none    .od-badge-dot { background: #9ca3af; }

    .od-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 14px;
    }
    .od-card {
        background: #fff;
        border: 0.5px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px 20px;
    }
    .od-card-label {
        font-size: 10.5px;
        font-weight: 500;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 14px;
    }
    .od-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 0.5px solid #f3f4f6;
    }
    .od-row:last-child { border-bottom: none; }
    .od-label { font-size: 13px; color: #6b7280; }
    .od-value { font-size: 13px; font-weight: 500; color: #111827; }
    .od-mono  { font-family: 'Courier New', monospace; font-size: 12.5px; }

    .od-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 12px;
        margin-top: 4px;
        border-top: 0.5px dashed #e5e7eb;
    }
    .od-total-label { font-size: 13.5px; font-weight: 600; color: #111827; }
    .od-total-value { font-size: 18px; font-weight: 600; color: #0F6E56; }

    .od-paid-on {
        font-size: 11.5px;
        color: #9ca3af;
        margin-top: 2px;
        display: block;
        text-align: right;
    }

    .od-actions { display: flex; gap: 10px; margin-top: 4px; }

    .btn-mark-paid {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        background: #1D9E75;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.15s;
    }
    .btn-mark-unpaid {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        background: transparent;
        color: #6b7280;
        border: 0.5px solid #d1d5db;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.15s;
    }

    @media (max-width: 640px) {
        .od-grid { grid-template-columns: 1fr; }
        .od-header { flex-direction: column; gap: 12px; }
    }
</style>

<a href="{{ route('orders.index') }}" class="od-back">
    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
        <path d="M8.5 3L5 7l3.5 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    Back to Orders
</a>

<div class="od-header">
    <div>
        <h1 class="od-title">Order Details — #{{ $order->id }}</h1>
        <p class="od-subtitle">{{ $order->created_at->format('F d, Y · h:i A') }}</p>
    </div>

    @if($order->payment)
        @if($order->payment->status === 'Paid')
            <span class="od-badge badge-paid">
                <span class="od-badge-dot"></span> Paid
            </span>
        @else
            <span class="od-badge badge-unpaid">
                <span class="od-badge-dot"></span> Unpaid
            </span>
        @endif
    @else
        <span class="od-badge badge-none">
            <span class="od-badge-dot"></span> No payment record
        </span>
    @endif
</div>

<div class="od-grid">
    {{-- Order Info --}}
    <div class="od-card">
        <div class="od-card-label">Order Info</div>

        <div class="od-row">
            <span class="od-label">Order number</span>
            <span class="od-value od-mono">#{{ $order->id }}</span>
        </div>
        <div class="od-row">
            <span class="od-label">Rice variety</span>
            <span class="od-value">{{ $order->riceItem->name ?? 'N/A' }}</span>
        </div>
        <div class="od-row">
            <span class="od-label">Order date</span>
            <span class="od-value">{{ $order->created_at->format('F d, Y') }}</span>
        </div>
        <div class="od-row">
            <span class="od-label">Payment status</span>
            @if($order->payment)
                @if($order->payment->status === 'Paid')
                    <span class="od-badge badge-paid" style="font-size:11.5px;padding:3px 10px;">
                        <span class="od-badge-dot"></span> Paid
                    </span>
                @else
                    <span class="od-badge badge-unpaid" style="font-size:11.5px;padding:3px 10px;">
                        <span class="od-badge-dot"></span> Unpaid
                    </span>
                @endif
            @else
                <span class="od-badge badge-none" style="font-size:11.5px;padding:3px 10px;">
                    <span class="od-badge-dot"></span> None
                </span>
            @endif
        </div>
        @if($order->payment && $order->payment->paid_at)
        <div class="od-row">
            <span class="od-label">Paid on</span>
            <span class="od-value">{{ $order->payment->paid_at->format('M d, Y') }}</span>
        </div>
        @endif
    </div>

    {{-- Pricing --}}
    <div class="od-card">
        <div class="od-card-label">Pricing Breakdown</div>

        <div class="od-row">
            <span class="od-label">Quantity</span>
            <span class="od-value">{{ $order->quantity_kg }} kg</span>
        </div>
        <div class="od-row">
            <span class="od-label">Price per kg</span>
            <span class="od-value">₱{{ number_format($order->price_per_kg, 2) }}</span>
        </div>
        <div class="od-total-row">
            <span class="od-total-label">Total Amount</span>
            <span class="od-total-value">₱{{ number_format($order->total_amount, 2) }}</span>
        </div>
    </div>
</div>

{{-- Actions --}}
@if($order->payment)
<div class="od-actions">
    @if($order->payment->status === 'Unpaid')
        <form method="POST" action="{{ route('payments.markPaid', $order->payment) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-mark-paid">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M2.5 7l3 3 6-6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Mark as Paid
            </button>
        </form>
    @else
        <form method="POST" action="{{ route('payments.markUnpaid', $order->payment) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-mark-unpaid">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M10 4L4 10M4 4l6 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                </svg>
                Mark as Unpaid
            </button>
        </form>
    @endif
</div>
@endif

@endsection