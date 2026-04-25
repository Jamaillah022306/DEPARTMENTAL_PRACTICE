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

    /* ── Stat Cards ── */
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
        gap: 8px;
        transition: box-shadow 0.2s;
    }
    .stat-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
    .stat-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: var(--muted);
    }
    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -0.5px;
        line-height: 1;
        text-align: right;
    }
    .stat-sub {
        font-size: 11px;
        color: var(--muted);
        text-align: right;
    }

    /* ── Two Column Layout ── */
    .dash-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    /* ── Section Card ── */
    .dash-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .dash-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
    }
    .dash-card-header h3 { font-size: 14px; font-weight: 600; color: var(--text); }
    .dash-card-header a { font-size: 12px; color: var(--brand); text-decoration: none; font-weight: 500; }
    .dash-card-header a:hover { text-decoration: underline; }

    /* ── Recent Orders Table ── */
    .mini-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
    .mini-table th {
        padding: 10px 16px;
        text-align: left;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: white;
        background: #000000;
        border-bottom: 1px solid var(--border);
    }
    .mini-table td {
        padding: 10px 16px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
        color: var(--text);
    }
    .mini-table tbody tr:last-child td { border-bottom: none; }
    .empty-state {
        padding: 32px;
        text-align: center;
        color: var(--muted);
        font-size: 13px;
    }

    /* ── Stock Levels ── */
    .stock-list { padding: 0; }
    .stock-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
        border-bottom: 1px solid var(--border);
        font-size: .88rem;
    }
    .stock-item:last-child { border-bottom: none; }
    .stock-name { font-weight: 500; color: var(--text); }
    .stock-meta { font-size: 11px; color: var(--muted); margin-top: 2px; }
    .stock-qty {
        font-size: .82rem;
        font-weight: 600;
        padding: .2rem .65rem;
        border-radius: 20px;
    }
    .stock-qty.critical { background: #fee2e2; color: #b91c1c; }
    .stock-qty.warning  { background: #fef3c7; color: #92400e; }
    .stock-qty.good     { background: #dcfce7; color: #15803d; }

    /* ── Status badges in table ── */
    .tbl-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 20px;
    }
    .tbl-badge.paid   { background: #dcfce7; color: #15803d; }
    .tbl-badge.unpaid { background: #fee2e2; color: #b91c1c; }
    .tbl-badge.none   { background: #f3f4f6; color: #6b7280; }

    /* ── Alert Banner ── */
    .alert-banner {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        color: #92400e;
        margin-bottom: 20px;
    }
</style>

{{-- Header --}}
<div class="dash-header">
    <h1>Good day, {{ Auth::user()->name }}!</h1>
    <p>Here's what's happening with your rice business today.</p>
</div>

{{-- Low Stock Alert --}}
@if($lowStockItems->count() > 0)
<div class="alert-banner">
    ⚠️ <strong>Low Stock Alert:</strong>&nbsp;
    {{ $lowStockItems->count() }} rice item(s) are running low on stock. Check inventory below.
</div>
@endif

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-label">Rice Products</span>
        <div class="stat-number">{{ $totalRiceItems }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-label">Total Orders</span>
        <div class="stat-number">{{ $totalOrders }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-label">Total Paid</span>
        <div class="stat-number">₱{{ number_format($totalPaid, 2) }}</div>
    </div>
    <div class="stat-card">
        <span class="stat-label">Unpaid</span>
        <div class="stat-number" style="color: #b91c1c;">₱{{ number_format($totalUnpaid, 2) }}</div>
    </div>
</div>

{{-- Recent Orders + Stock Levels --}}
<div class="dash-grid">

    {{-- Recent Orders --}}
    <div class="dash-card">
        <div class="dash-card-header">
            <h3>Recent Orders</h3>
        </div>
        @if($recentOrders->count() > 0)
        <table class="mini-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Rice</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" style="color: var(--brand); font-weight: 600; text-decoration: none;">
                            #{{ $order->id }}
                        </a>
                    </td>
                    <td>{{ $order->riceItem->name ?? 'N/A' }}</td>
                    <td>{{ $order->quantity_kg }} kg</td>
                    <td>₱{{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        @if($order->payment)
                            @if($order->payment->status === 'Paid')
                                <span class="tbl-badge paid">Paid</span>
                            @else
                                <span class="tbl-badge unpaid">Unpaid</span>
                            @endif
                        @else
                            <span class="tbl-badge none">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">No orders yet.</div>
        @endif
    </div>

    {{-- Stock Levels --}}
    <div class="dash-card">
        <div class="dash-card-header">
            <h3>Rice Stock Levels</h3>
        </div>
        @if($riceItems->count() > 0)
        <div class="stock-list">
            @foreach($riceItems as $item)
            @php
                $level = $item->stock_quantity <= 10 ? 'critical' : ($item->stock_quantity <= 25 ? 'warning' : 'good');
            @endphp
            <div class="stock-item">
                <div>
                    <div class="stock-name">{{ $item->name }}</div>
                    <div class="stock-meta">₱{{ number_format($item->price_per_kg, 2) }} / kg</div>
                </div>
                <span class="stock-qty {{ $level }}">{{ $item->stock_quantity }} kg</span>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">No rice items found.</div>
        @endif
    </div>
</div>
@endsection