@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center py-5">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #2563eb, #3b82f6);">
                    <i class="bi bi-person text-white" style="font-size: 2rem;"></i>
                </div>
                <h1 class="h3 fw-bold">Welcome Back</h1>
                <p class="text-muted">Sign in to continue shopping</p>
            </div>
            <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" style="border-radius: 8px; padding: 12px;" placeholder="your@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" style="border-radius: 8px; padding: 12px;" placeholder="Enter your password" required>
                        </div>
                        <button class="btn w-100" type="submit" style="background: #2563eb; color: white; border-radius: 8px; padding: 14px;">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </form>
                    <hr class="my-4">
                    <p class="text-center text-muted mb-0">
                        Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none" style="color: #2563eb;">Create one</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
