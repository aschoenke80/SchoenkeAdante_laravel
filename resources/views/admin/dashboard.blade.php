@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
    @if(!($isSeller ?? false))
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Total Users</h6>
                <h3 class="fw-bold">{{ $totalUsers }}</h3>
            </div>
        </div>
    </div>
    @endif
    <div class="col-md-{{ ($isSeller ?? false) ? '4' : '3' }}">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">{{ ($isSeller ?? false) ? 'My Products' : 'Total Products' }}</h6>
                <h3 class="fw-bold">{{ $totalProducts }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-{{ ($isSeller ?? false) ? '4' : '3' }}">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">{{ ($isSeller ?? false) ? 'Orders with My Products' : 'Total Orders' }}</h6>
                <h3 class="fw-bold">{{ $totalOrders }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-{{ ($isSeller ?? false) ? '4' : '3' }}">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">{{ ($isSeller ?? false) ? 'My Sales' : 'Total Sales' }}</h6>
                <h3 class="fw-bold">{{ currency($totalSales) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ ($isSeller ?? false) ? 'Recent Orders (My Products)' : 'Recent Orders' }}</h5>
                <ul class="list-group list-group-flush">
                    @forelse($recentOrders as $order)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>#{{ $order->id }} - {{ $order->user->name ?? 'N/A' }}</span>
                            <span>{{ currency($order->total_price) }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No orders yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ ($isSeller ?? false) ? 'My Low Stock Products' : 'Low Stock' }}</h5>
                <ul class="list-group list-group-flush">
                    @forelse($lowStockProducts as $product)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $product->name }}</span>
                            <span class="badge bg-{{ $product->stock <= 2 ? 'danger' : 'warning' }}">{{ $product->stock }} left</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">All products are well stocked!</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
