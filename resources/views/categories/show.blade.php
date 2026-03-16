@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('categories.index') }}" class="text-decoration-none">Categories</a></li>
            <li class="breadcrumb-item active">{{ $category->name }}</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $category->name }}</h1>
            <p class="text-muted mb-0">{{ $category->description }}</p>
        </div>
        <span class="text-muted">{{ $products->total() }} products</span>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <a href="{{ route('products.show', $product) }}">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x300/f8fafc/94a3b8?text=' . urlencode($product->name) }}" alt="{{ $product->name }}">
                    </a>
                    <div class="card-body">
                        <div class="product-brand">{{ $product->brand ?? 'ShopHub' }}</div>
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
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #cbd5e1;"></i>
                    <p class="mt-3 text-muted">No products in this category yet.</p>
                    <a href="{{ route('products.index') }}" class="btn" style="background: #2563eb; color: white;">Browse All Products</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
