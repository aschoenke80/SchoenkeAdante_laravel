@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Promotions</h1>

<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Create Promotion</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.promotions.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Summer Sale" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="percentage">Percentage Off</option>
                        <option value="fixed">Fixed Amount</option>
                        <option value="banner">Banner Only</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Value</label>
                    <input type="number" step="0.01" name="value" class="form-control" placeholder="e.g. 20">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Promo Code</label>
                    <input type="text" name="code" class="form-control" placeholder="e.g. SUMMER20">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Active</label>
                    <div class="form-check mt-2">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="new-active" checked>
                        <label class="form-check-label" for="new-active">Yes</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" placeholder="Promotion details">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="datetime-local" name="starts_at" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="datetime-local" name="ends_at" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Banner Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-dark d-block w-100" type="submit">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Code</th>
                    <th>Value</th>
                    <th>Status</th>
                    <th>Period</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($promotions as $promo)
                    <tr>
                        <td>
                            <strong>{{ $promo->title }}</strong>
                            @if($promo->description)
                                <small class="text-muted d-block">{{ Str::limit($promo->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $promo->type === 'percentage' ? 'primary' : ($promo->type === 'fixed' ? 'success' : 'secondary') }}">
                                {{ ucfirst($promo->type) }}
                            </span>
                        </td>
                        <td>
                            @if($promo->code)
                                <code>{{ $promo->code }}</code>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($promo->value)
                                {{ $promo->type === 'percentage' ? $promo->value . '%' : '$' . number_format($promo->value, 2) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($promo->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <small>
                                @if($promo->starts_at || $promo->ends_at)
                                    {{ $promo->starts_at?->format('M d') ?? 'Start' }} - {{ $promo->ends_at?->format('M d, Y') ?? 'No end' }}
                                @else
                                    <span class="text-muted">Always</span>
                                @endif
                            </small>
                        </td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.promotions.destroy', $promo) }}" class="d-inline" onsubmit="return confirm('Delete this promotion?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No promotions yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $promotions->links() }}
</div>
@endsection
