@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center py-5">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #2563eb, #3b82f6);">
                    <i class="bi bi-person-plus text-white" style="font-size: 2rem;"></i>
                </div>
                <h1 class="h3 fw-bold">Create Account</h1>
                <p class="text-muted">Join ShopHub and start shopping</p>
            </div>
            <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" style="border-radius: 8px; padding: 12px;" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" style="border-radius: 8px; padding: 12px;" placeholder="your@email.com" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" style="border-radius: 8px; padding: 12px;" placeholder="Create password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" style="border-radius: 8px; padding: 12px;" placeholder="Confirm password" required>
                            </div>
                        </div>
                        <button class="btn w-100 mt-2" type="submit" style="background: #2563eb; color: white; border-radius: 8px; padding: 14px;">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </button>
                    </form>
                    <hr class="my-4">
                    <p class="text-center text-muted mb-0">
                        Already have an account? <a href="{{ route('login') }}" class="text-decoration-none" style="color: #2563eb;">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
