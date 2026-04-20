@extends('layouts.app')
@section('title', 'Orders')

@section('content')
<div class="page-header">
    <h1>📦 Order Management</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ New Order</a>
</div>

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
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">👁 View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">No orders yet. <a href="{{ route('orders.create') }}">Create one!</a></td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $orders->links() }}
@endsection
