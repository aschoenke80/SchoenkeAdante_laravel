@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active">Shopping Cart</li>
        </ol>
    </nav>

    <h1 class="h3 fw-bold mb-4">Shopping Cart</h1>

    @if($cartItems->isEmpty())
        <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
            <div class="card-body text-center py-5">
                <i class="bi bi-cart-x" style="font-size: 4rem; color: #cbd5e1;"></i>
                <h4 class="mt-3">Your cart is empty</h4>
                <p class="text-muted mb-4">Looks like you haven't added any products to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="btn" style="background: #2563eb; color: white; border-radius: 8px; padding: 12px 32px;">
                    <i class="bi bi-arrow-left me-2"></i> Continue Shopping
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-body p-0">
                        @foreach($cartItems as $item)
                            <div class="p-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="row align-items-center g-3">
                                    <div class="col-auto">
                                        <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/80x80/f8fafc/94a3b8?text=Product' }}" alt="{{ $item->product->name }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-1 fw-bold">{{ $item->product->name }}</h6>
                                        <p class="text-muted small mb-0">{{ $item->product->category?->name ?? 'Uncategorized' }}</p>
                                    </div>
                                    <div class="col-auto">
                                        <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control text-center" style="width: 70px; border-radius: 8px;">
                                            <button class="btn btn-sm" style="background: #f1f5f9; border-radius: 8px;" type="submit">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-auto text-end" style="min-width: 100px;">
                                        <p class="fw-bold mb-1" style="color: #2563eb;">{{ currency($item->product->price * $item->quantity) }}</p>
                                        <small class="text-muted">{{ currency($item->product->price) }} each</small>
                                    </div>
                                    <div class="col-auto">
                                        <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm text-danger" type="submit" style="background: #fef2f2; border-radius: 8px;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal ({{ $cartItems->count() }} items)</span>
                            <span>{{ currency($subtotal) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold h5 mb-0" style="color: #2563eb;">{{ currency($subtotal) }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn w-100" style="background: #2563eb; color: white; border-radius: 12px; padding: 14px;">
                            <i class="bi bi-lock me-2"></i> Proceed to Checkout
                        </a>
                        <a href="{{ route('products.index') }}" class="btn w-100 mt-2" style="background: #f1f5f9; border-radius: 12px; padding: 14px;">
                            Continue Shopping
                        </a>
                    </div>
                </div>
                <div class="card mt-3" style="border-radius: 12px; background: #f8fafc; border: none;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check" style="color: #2563eb;"></i>
                            <small>Secure checkout with SSL encryption</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
