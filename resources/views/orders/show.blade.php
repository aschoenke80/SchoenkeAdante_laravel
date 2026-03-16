@extends('layouts.app')

@section('content')
<div class="container">
    @php
        $statusColors = [
            'pending' => ['bg' => '#fef3c7', 'text' => '#92400e'],
            'paid' => ['bg' => '#dbeafe', 'text' => '#1e40af'],
            'processing' => ['bg' => '#ede9fe', 'text' => '#5b21b6'],
            'shipped' => ['bg' => '#e0e7ff', 'text' => '#3730a3'],
            'completed' => ['bg' => '#d1fae5', 'text' => '#065f46'],
            'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
        ];
        $statusSteps = ['pending', 'paid', 'processing', 'shipped', 'completed'];
        $currentStep = array_search($order->status, $statusSteps);
    @endphp

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}" class="text-decoration-none">Orders</a></li>
            <li class="breadcrumb-item active">Order #{{ $order->id }}</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Order #{{ $order->id }}</h1>
            <p class="text-muted mb-0">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
        </div>
        <a href="{{ route('orders.index') }}" class="btn" style="background: #f1f5f9; border-radius: 8px; padding: 10px 20px;">
            <i class="bi bi-arrow-left me-1"></i> Back to Orders
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-geo-alt me-2" style="color: #2563eb;"></i>Order Tracking</h5>
                </div>
                <div class="card-body p-4">
                    @if($order->status !== 'cancelled')
                        <div class="d-flex justify-content-between position-relative mb-2" style="padding: 0 5%;">
                            <div class="position-absolute" style="top: 20px; left: 10%; right: 10%; height: 4px; background: #e2e8f0; z-index: 0; border-radius: 2px;">
                                <div style="background: #2563eb; height: 100%; width: {{ $currentStep !== false ? ($currentStep / (count($statusSteps) - 1)) * 100 : 0 }}%; border-radius: 2px;"></div>
                            </div>
                            @foreach($statusSteps as $index => $step)
                                <div class="text-center position-relative" style="z-index: 1;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px; {{ $currentStep !== false && $index <= $currentStep ? 'background: #2563eb; color: white;' : 'background: #f1f5f9; color: #94a3b8; border: 2px solid #e2e8f0;' }}">
                                        @if($currentStep !== false && $index < $currentStep)
                                            <i class="bi bi-check-lg"></i>
                                        @elseif($currentStep !== false && $index === $currentStep)
                                            <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                        @else
                                            <span>{{ $index + 1 }}</span>
                                        @endif
                                    </div>
                                    <small class="{{ $currentStep !== false && $index <= $currentStep ? 'fw-bold' : 'text-muted' }}">{{ ucfirst($step) }}</small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-x-circle" style="font-size: 3rem; color: #ef4444;"></i>
                            <p class="mt-2 mb-0 text-danger fw-bold">This order has been cancelled</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($order->delivery)
                <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-truck me-2" style="color: #2563eb;"></i>Delivery Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                                    <small class="text-muted d-block mb-1">Delivery Status</small>
                                    <span class="badge" style="background: {{ $order->delivery->status === 'delivered' ? '#d1fae5' : '#dbeafe' }}; color: {{ $order->delivery->status === 'delivered' ? '#065f46' : '#1e40af' }}; padding: 6px 12px; border-radius: 20px;">
                                        {{ ucfirst(str_replace('_', ' ', $order->delivery->status)) }}
                                    </span>
                                </div>
                            </div>
                            @if($order->delivery->carrier)
                                <div class="col-md-6">
                                    <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                                        <small class="text-muted d-block mb-1">Carrier</small>
                                        <strong>{{ $order->delivery->carrier }}</strong>
                                    </div>
                                </div>
                            @endif
                            @if($order->delivery->tracking_number)
                                <div class="col-md-6">
                                    <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                                        <small class="text-muted d-block mb-1">Tracking Number</small>
                                        <code style="background: #eff6ff; color: #2563eb; padding: 4px 8px; border-radius: 4px;">{{ $order->delivery->tracking_number }}</code>
                                    </div>
                                </div>
                            @endif
                            @if($order->delivery->shipped_at)
                                <div class="col-md-6">
                                    <div class="p-3" style="background: #f8fafc; border-radius: 12px;">
                                        <small class="text-muted d-block mb-1">Shipped Date</small>
                                        <strong>{{ $order->delivery->shipped_at->format('M d, Y g:i A') }}</strong>
                                    </div>
                                </div>
                            @endif
                            @if($order->delivery->delivered_at)
                                <div class="col-md-6">
                                    <div class="p-3" style="background: #d1fae5; border-radius: 12px;">
                                        <small class="text-muted d-block mb-1"><i class="bi bi-check-circle text-success"></i> Delivered</small>
                                        <strong>{{ $order->delivery->delivered_at->format('M d, Y g:i A') }}</strong>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if($order->delivery->notes)
                            <div class="mt-3 p-3" style="background: #fffbeb; border-radius: 12px;">
                                <small class="text-muted d-block mb-1">Delivery Notes</small>
                                <span>{{ $order->delivery->notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-bag me-2" style="color: #2563eb;"></i>Items Ordered</h5>
                </div>
                <div class="card-body p-0">
                    @foreach($order->items as $item)
                        <div class="p-4 d-flex align-items-center gap-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/80x80/f8fafc/94a3b8?text=P' }}" alt="{{ $item->product->name }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                            <div class="flex-grow-1">
                                <a href="{{ route('products.show', $item->product) }}" class="text-decoration-none fw-bold" style="color: #1e293b;">
                                    {{ $item->product->name }}
                                </a>
                                <p class="text-muted mb-0 small">Quantity: {{ $item->quantity }} × {{ currency($item->price) }}</p>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold" style="color: #2563eb;">{{ currency($item->price * $item->quantity) }}</span>
                            </div>
                        </div>
                    @endforeach
                    <div class="p-4" style="background: #f8fafc; border-radius: 0 0 16px 16px;">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold h5 mb-0">Order Total</span>
                            <span class="fw-bold h4 mb-0" style="color: #2563eb;">{{ currency($order->total_price) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2" style="color: #2563eb;"></i>Order Summary</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block">Order Status</small>
                        <span class="badge" style="background: {{ $statusColors[$order->status]['bg'] ?? '#f1f5f9' }}; color: {{ $statusColors[$order->status]['text'] ?? '#475569' }}; padding: 8px 14px; border-radius: 20px; font-weight: 500;">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Order Date</small>
                        <strong>{{ $order->created_at->format('M d, Y') }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Order Time</small>
                        <strong>{{ $order->created_at->format('g:i A') }}</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block">Payment Method</small>
                        <strong>{{ ucfirst($order->payment_method) }}</strong>
                    </div>
                </div>
            </div>

            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-house me-2" style="color: #2563eb;"></i>Shipping Address</h5>
                </div>
                <div class="card-body p-4">
                    <p class="mb-0" style="line-height: 1.7;">{{ $order->shipping_address }}</p>
                </div>
            </div>

            <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-receipt me-2" style="color: #2563eb;"></i>Payment Summary</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>{{ currency($order->total_price) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Total Paid</span>
                        <span class="fw-bold h5 mb-0" style="color: #2563eb;">{{ currency($order->total_price) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
