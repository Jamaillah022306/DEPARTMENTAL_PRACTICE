@extends('layouts.app')
@section('title', 'Payments')

@section('content')
<div class="page-header">
    <h1>💳 Payment History</h1>
</div>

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
                <td class="actions">
                    @if($payment->status === 'Unpaid')
                        <form method="POST" action="{{ route('payments.markPaid', $payment) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success">✅ Mark Paid</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('payments.markUnpaid', $payment) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-warning">↩ Unpaid</button>
                        </form>
                    @endif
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
