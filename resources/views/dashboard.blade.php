@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .dash-header { margin-bottom: 28px; }
    .dash-header h1 {
        font-family: 'DM Serif Display', serif;
        font-size: 28px;
        color: var(--text);
        letter-spacing: -0.5px;
        margin-bottom: 4px;
    }
    .dash-header p { font-size: 14px; color: var(--muted); }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        transition: box-shadow 0.2s;
    }

    .stat-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }

    .stat-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: var(--muted);
    }

    .stat-badge {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
    }

    .badge-teal  { background: #E8F5EE; }
    .badge-blue  { background: #EFF6FF; }
    .badge-green { background: #F0FDF4; }
    .badge-amber { background: #FFFBEB; }

    .stat-number {
        font-size: 26px;
        font-weight: 600;
        color: var(--text);
        letter-spacing: -0.5px;
        line-height: 1;
    }

    .stat-sub {
        font-size: 12px;
        color: var(--muted);
    }

    /* Quick Actions */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .action-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.15s;
    }

    .action-card:hover {
        border-color: var(--brand-mid);
        background: var(--brand-light);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(29, 106, 74, 0.1);
    }

    .action-icon {
        width: 44px; height: 44px;
        border-radius: 10px;
        background: var(--brand-light);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .action-card:hover .action-icon {
        background: rgba(255,255,255,0.7);
    }

    .action-text strong {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 2px;
    }

    .action-text span {
        font-size: 12px;
        color: var(--muted);
    }
</style>

<div class="dash-header">
    <h1>Good day, {{ Auth::user()->name }}!</h1>
    <p>Here's what's happening with your rice business today.</p>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-label">Rice Products</span>
        </div>
        <div>
            <div class="stat-number">{{ $totalRiceItems }}</div>
            <div class="stat-sub">Items in catalog</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-label">Total Orders</span>
        </div>
        <div>
            <div class="stat-number">{{ $totalOrders }}</div>
            <div class="stat-sub">All time orders</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-label">Total Paid</span>
        </div>
        <div>
            <div class="stat-number">₱{{ number_format($totalPaid, 2) }}</div>
            <div class="stat-sub">Collected revenue</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <span class="stat-label">Unpaid</span>
        </div>
        <div>
            <div class="stat-number">₱{{ number_format($totalUnpaid, 2) }}</div>
            <div class="stat-sub">Pending collection</div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="section-header">
    <span class="section-title">Quick Actions</span>
</div>

<div class="actions-grid">
    <a href="{{ route('rice.create') }}" class="action-card">
        <div class="action-text">
            <strong>Add Rice Item</strong>
            <span>Add new product to catalog</span>
        </div>
    </a>

    <a href="{{ route('orders.create') }}" class="action-card">
        <div class="action-text">
            <strong>New Order</strong>
            <span>Create a customer order</span>
        </div>
    </a>

    <a href="{{ route('payments.index') }}" class="action-card">
        <div class="action-text">
            <strong>View Payments</strong>
            <span>Track payment records</span>
        </div>
    </a>
</div>
@endsection