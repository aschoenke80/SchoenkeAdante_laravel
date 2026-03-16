@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold mb-0">All Products</h1>
        <span class="text-muted">{{ $products->total() }} products found</span>
    </div>

    <div class="card mb-4" style="border-radius: 12px; border: 1px solid #e2e8f0;">
        <div class="card-body">
            <form method="GET" action="{{ route('products.index') }}" class="row g-3 align-items-end">
                <input type="hidden" name="q" value="{{ request('q') }}">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Brand</label>
                    <select name="brand" class="form-select">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand }}" @selected(request('brand') == $brand)>{{ $brand }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Min Price</label>
                    <input type="number" step="0.01" name="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="$0">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Max Price</label>
                    <input type="number" step="0.01" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="$999">
                </div>
                <div class="col-md-2">
                    <button class="btn w-100" style="background: #2563eb; color: white;">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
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
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #cbd5e1;"></i>
                    <p class="mt-3 text-muted">No products found matching your criteria.</p>
                    <a href="{{ route('products.index') }}" class="btn" style="background: #2563eb; color: white;">View All Products</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
