@extends('layouts.app')
@section('title', 'Payments')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    .page-header h1 { font-size: 1.6rem; color: #000; }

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
    .data-table a { color: #1256e7; text-decoration: none; }
    .action-btns { display: flex; gap: .4rem; align-items: center; }
    .action-btns .btn {
        display: inline-flex; align-items: center;
        padding: .3rem .75rem; font-size: .8rem; border-radius: 6px;
        font-weight: 500; white-space: nowrap; border: none; cursor: pointer;
        transition: opacity .15s, transform .1s; text-decoration: none;
    }
    .action-btns .btn-success { background: #2e7d32; color: #fff; }
    .action-btns .btn-warning { background: #f57c00; color: #fff; }
</style>

<div class="page-header">
    <h1>Payment History</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>Payment #</th>
                <th>Order #</th>
                <th>Rice Item</th>
                <th>Quantity</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Paid At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td>#{{ $payment->id }}</td>
                <td>
                    <a href="{{ route('orders.show', $payment->order) }}">#{{ $payment->order_id }}</a>
                </td>
                <td>{{ $payment->order->riceItem->name ?? 'N/A' }}</td>
                <td>{{ $payment->order->quantity_kg }} kg</td>
                <td><strong>₱{{ number_format($payment->amount_paid, 2) }}</strong></td>
                <td>
                    <span class="badge {{ $payment->status === 'Paid' ? 'badge-green' : 'badge-red' }}">
                        {{ $payment->status }}
                    </span>
                </td>
                <td>{{ $payment->paid_at ? $payment->paid_at->format('M d, Y') : '—' }}</td>
                <td>
                    <div class="action-btns">
                        @if($payment->status === 'Unpaid')
                            <form method="POST" action="{{ route('payments.markPaid', $payment) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-success">Mark Paid</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('payments.markUnpaid', $payment) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-warning">Mark Unpaid</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">No payment records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $payments->links() }}
@endsection