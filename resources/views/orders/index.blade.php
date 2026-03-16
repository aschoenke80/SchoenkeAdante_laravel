@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active">My Orders</li>
        </ol>
    </nav>

    <h1 class="h3 fw-bold mb-4">Order History</h1>

    @php
        $statusColors = [
            'pending' => ['bg' => '#fef3c7', 'text' => '#92400e'],
            'paid' => ['bg' => '#dbeafe', 'text' => '#1e40af'],
            'processing' => ['bg' => '#ede9fe', 'text' => '#5b21b6'],
            'shipped' => ['bg' => '#e0e7ff', 'text' => '#3730a3'],
            'completed' => ['bg' => '#d1fae5', 'text' => '#065f46'],
            'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
        ];
    @endphp

    @if($orders->isEmpty())
        <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
            <div class="card-body text-center py-5">
                <i class="bi bi-bag-x" style="font-size: 4rem; color: #cbd5e1;"></i>
                <h4 class="mt-3">No orders yet</h4>
                <p class="text-muted mb-4">You haven't placed any orders yet. Start shopping!</p>
                <a href="{{ route('products.index') }}" class="btn" style="background: #2563eb; color: white; border-radius: 8px; padding: 12px 32px;">
                    <i class="bi bi-cart me-2"></i> Shop Now
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Order</small>
                                    <strong class="h5">#{{ $order->id }}</strong>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Date</small>
                                    <span>{{ $order->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Items</small>
                                    <span>{{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}</span>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Total</small>
                                    <span class="fw-bold" style="color: #2563eb;">{{ currency($order->total_price) }}</span>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Status</small>
                                    <span class="badge" style="background: {{ $statusColors[$order->status]['bg'] ?? '#f1f5f9' }}; color: {{ $statusColors[$order->status]['text'] ?? '#475569' }}; font-weight: 500; padding: 6px 12px; border-radius: 20px;">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    @if($order->delivery)
                                        <br><small class="text-muted mt-1 d-inline-block">
                                            <i class="bi bi-truck"></i> {{ ucfirst($order->delivery->status) }}
                                        </small>
                                    @endif
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn" style="background: #f1f5f9; border-radius: 8px; padding: 10px 20px;">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
