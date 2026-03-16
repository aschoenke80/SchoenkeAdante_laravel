@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-decoration-none">Cart</a></li>
            <li class="breadcrumb-item active">Checkout</li>
        </ol>
    </nav>

    <h1 class="h3 fw-bold mb-4">Checkout</h1>

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-person me-2" style="color: #2563eb;"></i>Contact Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" style="border-radius: 8px;" value="{{ old('full_name', auth()->user()->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" style="border-radius: 8px;" value="{{ old('email', auth()->user()->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" style="border-radius: 8px;" value="{{ old('phone') }}" placeholder="+1 (555) 123-4567" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-geo-alt me-2" style="color: #2563eb;"></i>Shipping Address</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Street Address *</label>
                                <input type="text" name="address_line1" class="form-control" style="border-radius: 8px;" value="{{ old('address_line1') }}" placeholder="123 Main Street" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Apartment, suite, etc. (optional)</label>
                                <input type="text" name="address_line2" class="form-control" style="border-radius: 8px;" value="{{ old('address_line2') }}" placeholder="Apt 4B">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" style="border-radius: 8px;" value="{{ old('city') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">State/Province *</label>
                                <input type="text" name="state" class="form-control" style="border-radius: 8px;" value="{{ old('state') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">ZIP/Postal *</label>
                                <input type="text" name="postal_code" class="form-control" style="border-radius: 8px;" value="{{ old('postal_code') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Country *</label>
                                <select name="country" class="form-select" style="border-radius: 8px;" required>
                                    <option value="">Select country</option>
                                    <option value="United States" {{ old('country') == 'United States' ? 'selected' : '' }}>United States</option>
                                    <option value="Canada" {{ old('country') == 'Canada' ? 'selected' : '' }}>Canada</option>
                                    <option value="United Kingdom" {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                    <option value="Australia" {{ old('country') == 'Australia' ? 'selected' : '' }}>Australia</option>
                                    <option value="Philippines" {{ old('country') == 'Philippines' ? 'selected' : '' }}>Philippines</option>
                                    <option value="Other" {{ old('country') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2" style="color: #2563eb;"></i>Payment Method</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="form-check p-3 mb-2" style="background: #f8fafc; border-radius: 12px;">
                            <input class="form-check-input" type="radio" name="payment_method" id="payment_cod" value="cod" {{ old('payment_method') == 'cod' ? 'checked' : '' }} required>
                            <label class="form-check-label ms-2" for="payment_cod">
                                <strong>Cash on Delivery</strong>
                                <small class="text-muted d-block">Pay when your order arrives</small>
                            </label>
                        </div>
                        <div class="form-check p-3 mb-2" style="background: #f8fafc; border-radius: 12px;">
                            <input class="form-check-input" type="radio" name="payment_method" id="payment_card" value="card" {{ old('payment_method') == 'card' ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="payment_card">
                                <strong>Credit/Debit Card</strong>
                                <small class="text-muted d-block">Visa, Mastercard, American Express</small>
                            </label>
                        </div>
                        <div class="form-check p-3" style="background: #f8fafc; border-radius: 12px;">
                            <input class="form-check-input" type="radio" name="payment_method" id="payment_wallet" value="wallet" {{ old('payment_method') == 'wallet' ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="payment_wallet">
                                <strong>Digital Wallet</strong>
                                <small class="text-muted d-block">PayPal, GCash, GrabPay</small>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-chat-text me-2" style="color: #2563eb;"></i>Order Notes (Optional)</h5>
                    </div>
                    <div class="card-body p-4">
                        <textarea name="order_notes" class="form-control" style="border-radius: 12px;" rows="3" placeholder="Special delivery instructions, gift message, etc.">{{ old('order_notes') }}</textarea>
                    </div>
                </div>

                <button class="btn btn-lg w-100" type="submit" style="background: #2563eb; color: white; border-radius: 12px; padding: 16px;">
                    <i class="bi bi-lock me-2"></i> Place Order
                </button>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="card sticky-top" style="top: 100px; border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-bag me-2" style="color: #2563eb;"></i>Order Summary</h5>
                </div>
                <div class="card-body p-4">
                    @foreach($cartItems as $item)
                        <div class="d-flex gap-3 {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/60x60/f8fafc/94a3b8?text=P' }}" alt="{{ $item->product->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;">{{ $item->product->name }}</h6>
                                <small class="text-muted">Qty: {{ $item->quantity }}</small>
                            </div>
                            <span class="fw-bold">{{ currency($item->product->price * $item->quantity) }}</span>
                        </div>
                    @endforeach
                    <hr class="my-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>{{ currency($subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between">
                        <strong class="h5 mb-0">Total</strong>
                        <strong class="h4 mb-0" style="color: #2563eb;">{{ currency($subtotal) }}</strong>
                    </div>
                </div>
            </div>
            <div class="card mt-3" style="border-radius: 12px; background: #eff6ff; border: none;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-shield-check" style="color: #2563eb;"></i>
                        <small><strong>Secure Checkout</strong></small>
                    </div>
                    <small class="text-muted">Your payment information is encrypted and secure.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
