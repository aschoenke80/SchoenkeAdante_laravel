@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active">Profile</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #2563eb, #3b82f6); color: white; font-size: 2.5rem; font-weight: 600;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-3">{{ $user->email }}</p>
                    <span class="badge" style="background: #eff6ff; color: #2563eb; padding: 8px 16px; border-radius: 20px;">
                        {{ ucfirst($user->role) }}
                    </span>
                    <hr class="my-4">
                    <div class="text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Member Since</span>
                            <strong>{{ $user->created_at->format('M Y') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-gear me-2" style="color: #2563eb;"></i>Account Settings</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-12">
                                <hr class="my-2">
                                <p class="text-muted small mb-3">Leave password fields blank to keep current password</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" style="border-radius: 8px;" placeholder="Enter new password">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" style="border-radius: 8px;" placeholder="Confirm new password">
                            </div>
                            <div class="col-12 mt-4">
                                <button class="btn" type="submit" style="background: #2563eb; color: white; border-radius: 8px; padding: 12px 32px;">
                                    <i class="bi bi-check-lg me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-header bg-white" style="border-radius: 16px 16px 0 0; border-bottom: 1px solid #e2e8f0;">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-lightning me-2" style="color: #2563eb;"></i>Quick Actions</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('orders.index') }}" class="card text-decoration-none h-100" style="border-radius: 12px; border: 1px solid #e2e8f0; transition: all 0.2s;">
                                <div class="card-body text-center p-3">
                                    <i class="bi bi-bag" style="font-size: 1.5rem; color: #2563eb;"></i>
                                    <p class="mb-0 mt-2 fw-bold" style="color: #1e293b;">My Orders</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cart.index') }}" class="card text-decoration-none h-100" style="border-radius: 12px; border: 1px solid #e2e8f0; transition: all 0.2s;">
                                <div class="card-body text-center p-3">
                                    <i class="bi bi-cart" style="font-size: 1.5rem; color: #2563eb;"></i>
                                    <p class="mb-0 mt-2 fw-bold" style="color: #1e293b;">Shopping Cart</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('products.index') }}" class="card text-decoration-none h-100" style="border-radius: 12px; border: 1px solid #e2e8f0; transition: all 0.2s;">
                                <div class="card-body text-center p-3">
                                    <i class="bi bi-shop" style="font-size: 1.5rem; color: #2563eb;"></i>
                                    <p class="mb-0 mt-2 fw-bold" style="color: #1e293b;">Browse Products</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
