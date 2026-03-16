<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ShopHub') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --primary-dark: #1e40af;
            --accent-orange: #f97316;
            --accent-yellow: #fbbf24;
        }
        body {
            background: #f8fafc;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .top-banner {
            background: linear-gradient(90deg, var(--primary-blue), var(--primary-dark));
            color: white;
            padding: 8px 0;
            font-size: 0.875rem;
        }
        .navbar {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 12px 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #1e293b;
        }
        .navbar-brand i {
            color: var(--primary-blue);
        }
        .search-box {
            background: #f1f5f9;
            border: none;
            border-radius: 8px;
            padding: 10px 16px 10px 40px;
            width: 100%;
            max-width: 400px;
        }
        .search-box:focus {
            background: #fff;
            box-shadow: 0 0 0 2px var(--primary-blue);
            outline: none;
        }
        .search-wrapper {
            position: relative;
            flex: 1;
            max-width: 400px;
        }
        .search-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .btn-admin {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.875rem;
            color: #475569;
            font-weight: 500;
        }
        .btn-admin:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        .nav-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #475569;
            text-decoration: none;
            transition: all 0.2s;
        }
        .nav-icon:hover {
            background: #f1f5f9;
            color: var(--primary-blue);
        }
        .nav-icon i {
            font-size: 1.25rem;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 0;
        }
        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .hero-section p {
            font-size: 1.125rem;
            opacity: 0.9;
            margin-bottom: 24px;
        }
        .btn-shop-now {
            background: white;
            color: var(--primary-blue);
            border: none;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
        }
        .btn-shop-now:hover {
            background: #f1f5f9;
            color: var(--primary-dark);
        }
        .btn-secondary-hero {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-secondary-hero:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        .category-section {
            padding: 48px 0;
            background: white;
        }
        .category-section h2 {
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 32px;
        }
        .category-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 2rem;
            transition: transform 0.2s;
        }
        .category-icon:hover {
            transform: scale(1.1);
        }
        .category-link {
            text-decoration: none;
            color: #1e293b;
            text-align: center;
            display: block;
        }
        .category-link:hover {
            color: var(--primary-blue);
        }
        .category-link span {
            font-weight: 500;
            font-size: 0.9rem;
        }
        .promo-banner {
            background: linear-gradient(90deg, var(--accent-orange), var(--accent-yellow));
            color: white;
            padding: 32px;
            border-radius: 16px;
            text-align: center;
            margin: 32px 0;
        }
        .promo-banner h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .promo-banner p {
            margin-bottom: 16px;
            opacity: 0.95;
        }
        .btn-promo {
            background: #1e293b;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-promo:hover {
            background: #0f172a;
            color: white;
        }
        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
            height: 100%;
        }
        .product-card:hover {
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transform: translateY(-4px);
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f8fafc;
        }
        .product-card .card-body {
            padding: 16px;
        }
        .product-brand {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .product-title {
            font-weight: 600;
            font-size: 1rem;
            color: #1e293b;
            margin: 4px 0 8px;
        }
        .product-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 8px;
        }
        .product-rating i {
            color: #fbbf24;
            font-size: 0.875rem;
        }
        .product-rating span {
            color: #64748b;
            font-size: 0.75rem;
        }
        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-blue);
        }
        .product-stock {
            font-size: 0.75rem;
            color: #10b981;
        }
        .product-stock.low {
            color: #ef4444;
        }
        .btn-add-cart {
            width: 100%;
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 12px;
        }
        .btn-add-cart:hover {
            background: var(--primary-dark);
            color: white;
        }
        .features-section {
            padding: 64px 0;
            background: white;
        }
        .features-section h2 {
            font-size: 1.75rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 48px;
        }
        .feature-card {
            text-align: center;
            padding: 24px;
        }
        .feature-icon {
            width: 64px;
            height: 64px;
            background: #eff6ff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        .feature-icon i {
            font-size: 1.75rem;
            color: var(--primary-blue);
        }
        .feature-card h5 {
            font-weight: 600;
            margin-bottom: 8px;
        }
        .feature-card p {
            color: #64748b;
            font-size: 0.9rem;
            margin: 0;
        }
        .site-footer {
            background: #1e293b;
            color: #cbd5e1;
            padding: 48px 0 24px;
        }
        .site-footer h5 {
            color: white;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .site-footer a {
            color: #94a3b8;
            text-decoration: none;
            display: block;
            padding: 4px 0;
            font-size: 0.9rem;
        }
        .site-footer a:hover {
            color: white;
        }
        .footer-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 12px;
        }
        .footer-brand i {
            color: var(--primary-blue);
        }
        .newsletter-input {
            background: #334155;
            border: none;
            color: white;
            padding: 12px 16px;
            border-radius: 8px 0 0 8px;
            flex: 1;
        }
        .newsletter-input::placeholder {
            color: #94a3b8;
        }
        .newsletter-input:focus {
            outline: none;
            background: #475569;
        }
        .btn-subscribe {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 0 8px 8px 0;
            font-weight: 600;
        }
        .social-icons a {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #334155;
            border-radius: 8px;
            color: #94a3b8;
            margin-right: 8px;
        }
        .social-icons a:hover {
            background: var(--primary-blue);
            color: white;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .section-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        .section-header a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="top-banner text-center">
    <i class="bi bi-tag-fill me-2"></i> Spring Sale: Up to 50% Off — Free shipping on orders over $50!
</div>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-bag-fill"></i>
            <span>ShopHub</span>
        </a>

        <form method="GET" action="{{ route('products.index') }}" class="search-wrapper d-none d-lg-flex mx-4">
            <i class="bi bi-search"></i>
            <input type="text" name="q" class="search-box" placeholder="Search products..." value="{{ request('q') }}">
        </form>

        <div class="d-flex align-items-center gap-2">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-admin d-none d-md-inline-flex">Switch to Admin</a>
                @elseif(auth()->user()->isSeller())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-admin d-none d-md-inline-flex">Sellers Dashboard</a>
                @endif
                @php
                    $unreadCount = \App\Models\Notification::forUser(auth()->id())->unread()->count();
                @endphp
                <a href="{{ route('notifications.index') }}" class="nav-icon position-relative" title="Notifications">
                    <i class="bi bi-bell"></i>
                    @if($unreadCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('cart.index') }}" class="nav-icon" title="Cart"><i class="bi bi-cart3"></i></a>
                <div class="dropdown">
                    <a href="#" class="nav-icon dropdown-toggle" data-bs-toggle="dropdown" title="Account"><i class="bi bi-person"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-box me-2"></i>Orders</a></li>
                        <li><a class="dropdown-item" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifications @if($unreadCount > 0)<span class="badge bg-danger">{{ $unreadCount }}</span>@endif</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="btn btn-admin">Login</a>
                <a href="{{ route('register') }}" class="nav-icon" title="Register"><i class="bi bi-person-plus"></i></a>
            @endguest
        </div>
    </div>
</nav>

<main>
    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand">
                    <i class="bi bi-bag-fill"></i> ShopHub
                </div>
                <p class="mb-3">Your one-stop destination for quality products at great prices.</p>
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Quick Links</h5>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('categories.index') }}">Categories</a>
                @auth
                    <a href="{{ route('orders.index') }}">Order Tracking</a>
                    <a href="{{ route('profile.index') }}">My Account</a>
                @endauth
            </div>
            <div class="col-6 col-lg-2">
                <h5>Customer Service</h5>
                <a href="#">Contact Us</a>
                <a href="#">Shipping Info</a>
                <a href="#">Returns</a>
                <a href="#">FAQ</a>
            </div>
            <div class="col-lg-4">
                <h5>Newsletter</h5>
                <p class="mb-3">Subscribe to get special offers and updates.</p>
                <div class="d-flex">
                    <input type="email" class="newsletter-input" placeholder="Enter your email">
                    <button class="btn-subscribe">Subscribe</button>
                </div>
            </div>
        </div>
        <hr class="my-4" style="border-color: #334155;">
        <div class="text-center" style="color: #64748b; font-size: 0.875rem;">
            &copy; {{ date('Y') }} ShopHub. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
