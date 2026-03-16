@extends('layouts.app')

@section('content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1>Discover Amazing Products</h1>
                <p>Shop the latest trends with free shipping on orders over $50</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-shop-now">Shop Now</a>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary-hero">Browse Categories</a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="category-section">
    <div class="container">
        <h2>Shop by Category</h2>
        <div class="row justify-content-center g-4">
            @php
                $categoryIcons = [
                    'Electronics' => ['icon' => 'bi-laptop', 'bg' => '#eff6ff', 'color' => '#2563eb'],
                    'Home & Kitchen' => ['icon' => 'bi-house', 'bg' => '#fef3c7', 'color' => '#d97706'],
                    'Fashion' => ['icon' => 'bi-handbag', 'bg' => '#fce7f3', 'color' => '#db2777'],
                    'Sports & Outdoors' => ['icon' => 'bi-bicycle', 'bg' => '#d1fae5', 'color' => '#059669'],
                    'Health & Beauty' => ['icon' => 'bi-heart', 'bg' => '#fee2e2', 'color' => '#dc2626'],
                    'Toys & Games' => ['icon' => 'bi-controller', 'bg' => '#e0e7ff', 'color' => '#4f46e5'],
                    'Office Supplies' => ['icon' => 'bi-briefcase', 'bg' => '#f3e8ff', 'color' => '#9333ea'],
                    'Pet Supplies' => ['icon' => 'bi-emoji-smile', 'bg' => '#ccfbf1', 'color' => '#14b8a6'],
                ];
            @endphp
            @foreach($categories->take(4) as $category)
                @php
                    $icon = $categoryIcons[$category->name] ?? ['icon' => 'bi-grid', 'bg' => '#f1f5f9', 'color' => '#475569'];
                @endphp
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="{{ route('categories.show', $category) }}" class="category-link">
                        <div class="category-icon" style="background: {{ $icon['bg'] }}; color: {{ $icon['color'] }};">
                            <i class="bi {{ $icon['icon'] }}"></i>
                        </div>
                        <span>{{ $category->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="container">
    @if($promotions->count() > 0)
        @php $promo = $promotions->first(); @endphp
        <div class="promo-banner">
            <h3>{{ $promo->title ?? 'Limited Time Offer!' }}</h3>
            <p>
                @if($promo->code)
                    Use code <strong>{{ $promo->code }}</strong> for 
                    {{ $promo->type === 'percentage' ? $promo->value . '% off' : '$' . number_format($promo->value, 2) . ' off' }}
                    orders over $200
                @else
                    {{ $promo->description ?? 'Special deals available now!' }}
                @endif
            </p>
            <a href="{{ route('products.index') }}" class="btn btn-promo">Shop Deals</a>
        </div>
    @else
        <div class="promo-banner">
            <h3>Limited Time Offer!</h3>
            <p>Use code <strong>SPRING50</strong> for $50 off orders over $200</p>
            <a href="{{ route('products.index') }}" class="btn btn-promo">Shop Deals</a>
        </div>
    @endif

    <div class="section-header">
        <h2>Featured Products</h2>
        <a href="{{ route('products.index') }}">View All <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row g-4">
        @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <a href="{{ route('products.show', $product) }}">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x300/f8fafc/94a3b8?text=' . urlencode($product->name) }}" alt="{{ $product->name }}">
                    </a>
                    <div class="card-body">
                        <div class="product-brand">{{ $product->brand ?? $product->category?->name ?? 'ShopHub' }}</div>
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                            <div class="product-title">{{ Str::limit($product->name, 30) }}</div>
                        </a>
                        <div class="product-rating">
                            @php $avg = $product->averageRating(); @endphp
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= round($avg) ? '-fill' : '' }}"></i>
                            @endfor
                            <span>({{ $product->reviews()->count() }})</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="product-price">{{ currency($product->price) }}</div>
                            <div class="product-stock {{ $product->stock <= 5 ? 'low' : '' }}">
                                Stock: {{ $product->stock }}
                            </div>
                        </div>
                        @auth
                            <form method="POST" action="{{ route('cart.store', $product) }}">
                                @csrf
                                <button type="submit" class="btn-add-cart">
                                    <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-add-cart text-center text-decoration-none d-block">
                                <i class="bi bi-cart-plus me-1"></i> Add to Cart
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<section class="features-section">
    <div class="container">
        <h2>Why Choose ShopHub?</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h5>Free Shipping</h5>
                    <p>Free delivery on orders over $50</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Quality Products</h5>
                    <p>Curated selection of premium items</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-tag"></i>
                    </div>
                    <h5>Best Prices</h5>
                    <p>Competitive pricing with great deals</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
