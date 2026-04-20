@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>📊 Dashboard</h1>
    <p>Welcome back, {{ Auth::user()->name }}!</p>
</div>

{{-- Summary Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🍚</div>
        <div class="stat-info">
            <span class="stat-number">{{ $totalRiceItems }}</span>
            <span class="stat-label">Rice Products</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-info">
            <span class="stat-number">{{ $totalOrders }}</span>
            <span class="stat-label">Total Orders</span>
        </div>
    </div>

    <div class="stat-card green">
        <div class="stat-icon">✅</div>
        <div class="stat-info">
            <span class="stat-number">₱{{ number_format($totalPaid, 2) }}</span>
            <span class="stat-label">Total Paid</span>
        </div>
    </div>

    <div class="stat-card red">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <span class="stat-number">₱{{ number_format($totalUnpaid, 2) }}</span>
            <span class="stat-label">Total Unpaid</span>
        </div>
    </div>
</div>

{{-- Quick Links --}}
<div class="quick-links">
    <h2>Quick Actions</h2>
    <div class="btn-group">
        <a href="{{ route('rice.create') }}"   class="btn btn-primary">+ Add Rice Item</a>
        <a href="{{ route('orders.create') }}"  class="btn btn-success">+ New Order</a>
        <a href="{{ route('payments.index') }}" class="btn btn-warning">View Payments</a>
    </div>
</div>
@endsection
