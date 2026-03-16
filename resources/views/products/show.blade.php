@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Products</a></li>
            @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category) }}" class="text-decoration-none">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-lg-6">
            <div class="card border-0" style="background: #f8fafc; border-radius: 16px; overflow: hidden;">
                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/600x500/f8fafc/94a3b8?text=' . urlencode($product->name) }}" class="img-fluid" alt="{{ $product->name }}" style="width: 100%; height: 400px; object-fit: cover;">
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge mb-2" style="background: #eff6ff; color: #2563eb;">{{ $product->category?->name ?? 'Uncategorized' }}</span>
            <h1 class="h2 fw-bold mb-2">{{ $product->name }}</h1>
            
            @if($product->brand)
                <p class="text-muted mb-3">By <strong>{{ $product->brand }}</strong></p>
            @endif
            
            @php
                $avgRating = $product->averageRating();
                $reviewCount = $product->reviews()->count();
            @endphp
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="product-rating">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                <span class="text-muted">{{ number_format($avgRating, 1) }} ({{ $reviewCount }} {{ Str::plural('review', $reviewCount) }})</span>
            </div>

            <p class="mb-4" style="color: #475569; line-height: 1.7;">{{ $product->description }}</p>
            
            <div class="d-flex align-items-baseline gap-3 mb-3">
                <span class="h2 fw-bold" style="color: #2563eb;">{{ currency($product->price) }}</span>
            </div>
            
            <div class="mb-4">
                @if($product->stock > 10)
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> In Stock ({{ $product->stock }} available)</span>
                @elseif($product->stock > 0)
                    <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i> Low Stock ({{ $product->stock }} left)</span>
                @else
                    <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Out of Stock</span>
                @endif
            </div>

            @auth
                <form method="POST" action="{{ route('cart.store', $product) }}" class="d-flex gap-3">
                    @csrf
                    <button type="submit" class="btn btn-lg flex-grow-1" style="background: #2563eb; color: white; border-radius: 12px; padding: 14px 32px;" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-cart-plus me-2"></i> Add to Cart
                    </button>
                    <button type="button" class="btn btn-lg" style="background: #f1f5f9; border-radius: 12px; padding: 14px 20px;">
                        <i class="bi bi-heart"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-lg w-100" style="background: #2563eb; color: white; border-radius: 12px; padding: 14px 32px;">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Login to Add to Cart
                </a>
            @endauth

            <div class="row g-3 mt-4">
                <div class="col-4 text-center">
                    <div style="background: #f8fafc; padding: 16px; border-radius: 12px;">
                        <i class="bi bi-truck" style="font-size: 1.5rem; color: #2563eb;"></i>
                        <p class="small mb-0 mt-2">Free Shipping</p>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div style="background: #f8fafc; padding: 16px; border-radius: 12px;">
                        <i class="bi bi-shield-check" style="font-size: 1.5rem; color: #2563eb;"></i>
                        <p class="small mb-0 mt-2">Secure Payment</p>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div style="background: #f8fafc; padding: 16px; border-radius: 12px;">
                        <i class="bi bi-arrow-counterclockwise" style="font-size: 1.5rem; color: #2563eb;"></i>
                        <p class="small mb-0 mt-2">Easy Returns</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4">Customer Reviews</h4>

            @auth
                @php
                    $userReview = $product->reviews()->where('user_id', auth()->id())->first();
                @endphp
                <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">{{ $userReview ? 'Update Your Review' : 'Write a Review' }}</h5>
                        <form method="POST" action="{{ route('reviews.store', $product) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Your Rating</label>
                                <div class="star-rating">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" {{ ($userReview?->rating ?? 0) == $i ? 'checked' : '' }} required>
                                        <label for="star{{ $i }}"><i class="bi bi-star-fill"></i></label>
                                    @endfor
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label">Your Review (optional)</label>
                                <textarea name="comment" id="comment" class="form-control" rows="3" style="border-radius: 12px;" placeholder="Share your experience with this product...">{{ $userReview?->comment }}</textarea>
                            </div>
                            <button type="submit" class="btn" style="background: #2563eb; color: white; border-radius: 8px; padding: 10px 24px;">
                                {{ $userReview ? 'Update Review' : 'Submit Review' }}
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert" style="background: #eff6ff; border: none; border-radius: 12px; color: #1e40af;">
                    <i class="bi bi-info-circle me-2"></i>
                    <a href="{{ route('login') }}" class="text-decoration-none">Login</a> to write a review.
                </div>
            @endauth

            @forelse($product->reviews()->with('user')->latest()->get() as $review)
                <div class="card mb-3" style="border-radius: 12px; border: 1px solid #e2e8f0;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #eff6ff; color: #2563eb; font-weight: 600;">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $review->user->name }}</strong>
                                        <p class="text-muted small mb-0">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="product-rating mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}" style="font-size: 0.875rem;"></i>
                                    @endfor
                                </div>
                            </div>
                            @auth
                                @if($review->user_id === auth()->id() || auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;" onclick="return confirm('Delete this review?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                        @if($review->comment)
                            <p class="mb-0 mt-2" style="color: #475569;">{{ $review->comment }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-chat-square-text" style="font-size: 3rem; color: #cbd5e1;"></i>
                    <p class="mt-3 text-muted">No reviews yet. Be the first to review this product!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}
.star-rating input {
    display: none;
}
.star-rating label {
    cursor: pointer;
    font-size: 1.5rem;
    color: #e2e8f0;
    padding: 0 2px;
}
.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label {
    color: #fbbf24;
}
.product-rating i {
    color: #fbbf24;
}
</style>
@endsection
