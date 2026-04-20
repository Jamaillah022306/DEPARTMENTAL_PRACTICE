@extends('layouts.app')
@section('title', 'Rice Menu')

@section('content')
<div class="page-header">
    <h1>🍚 Rice Menu Management</h1>
    <a href="{{ route('rice.create') }}" class="btn btn-primary">+ Add New Rice Item</a>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Rice Name</th>
                <th>Price / kg</th>
                <th>Stock (kg)</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riceItems as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $item->name }}</strong></td>
                <td>₱{{ number_format($item->price_per_kg, 2) }}</td>
                <td>
                    <span class="badge {{ $item->stock_quantity < 10 ? 'badge-red' : 'badge-green' }}">
                        {{ $item->stock_quantity }} kg
                    </span>
                </td>
                <td>{{ $item->description ?? '—' }}</td>
                <td class="actions">
                    <a href="{{ route('rice.edit', $item) }}" class="btn btn-sm btn-warning">✏ Edit</a>
                    <form method="POST" action="{{ route('rice.destroy', $item) }}"
                          onsubmit="return confirm('Delete this rice item?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">🗑 Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No rice items found. <a href="{{ route('rice.create') }}">Add one!</a></td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $riceItems->links() }}
@endsection
