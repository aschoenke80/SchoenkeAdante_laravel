@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active">Categories</li>
        </ol>
    </nav>

    <div class="text-center mb-5">
        <h1 class="h2 fw-bold mb-2">Shop by Category</h1>
        <p class="text-muted">Browse our wide selection of product categories</p>
    </div>

    <div class="row g-4">
        @php
            $categoryIcons = [
                'Electronics' => 'bi-phone',
                'Clothing' => 'bi-bag',
                'Home & Garden' => 'bi-house',
                'Sports' => 'bi-bicycle',
                'Books' => 'bi-book',
                'Toys' => 'bi-controller',
                'Beauty' => 'bi-stars',
                'Food' => 'bi-cup-straw',
                'Automotive' => 'bi-car-front',
                'Health' => 'bi-heart-pulse',
            ];
            $categoryColors = [
                '#3b82f6', '#8b5cf6', '#ec4899', '#ef4444', '#f97316', '#eab308', '#22c55e', '#14b8a6', '#06b6d4', '#6366f1'
            ];
        @endphp
        @foreach($categories as $index => $category)
            <div class="col-md-4 col-lg-3">
                <a href="{{ route('categories.show', $category) }}" class="card h-100 text-decoration-none" style="border-radius: 16px; border: 1px solid #e2e8f0; transition: all 0.3s ease;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: {{ $categoryColors[$index % count($categoryColors)] }}15;">
                            <i class="bi {{ $categoryIcons[$category->name] ?? 'bi-grid' }}" style="font-size: 2rem; color: {{ $categoryColors[$index % count($categoryColors)] }};"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-2" style="color: #1e293b;">{{ $category->name }}</h5>
                        @if($category->description)
                            <p class="card-text text-muted small mb-3">{{ Str::limit($category->description, 60) }}</p>
                        @endif
                        <span class="text-muted small">
                            {{ $category->products()->count() }} {{ Str::plural('product', $category->products()->count()) }}
                        </span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}
</style>
@endsection
