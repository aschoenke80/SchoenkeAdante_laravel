@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Suppliers</h1>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Add Supplier</h5>
        <form method="POST" action="{{ route('admin.suppliers.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="Supplier name" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" placeholder="Contact person">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" placeholder="Phone number">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" placeholder="Address">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Active</label>
                    <div class="form-check mt-2">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="new-is-active" checked>
                        <label class="form-check-label" for="new-is-active">Yes</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-dark w-100 d-block" type="submit">Create</button>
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
                    <th>Name</th>
                    <th>Contact Person</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                    <tr>
                        <td>
                            <input type="text" name="name" value="{{ $supplier->name }}" class="form-control form-control-sm" form="supplier-form-{{ $supplier->id }}" required>
                        </td>
                        <td>
                            <input type="text" name="contact_person" value="{{ $supplier->contact_person }}" class="form-control form-control-sm" form="supplier-form-{{ $supplier->id }}">
                        </td>
                        <td>
                            <input type="email" name="email" value="{{ $supplier->email }}" class="form-control form-control-sm" form="supplier-form-{{ $supplier->id }}">
                        </td>
                        <td>
                            <input type="text" name="phone" value="{{ $supplier->phone }}" class="form-control form-control-sm" form="supplier-form-{{ $supplier->id }}">
                        </td>
                        <td>
                            <input type="text" name="address" value="{{ $supplier->address }}" class="form-control form-control-sm" form="supplier-form-{{ $supplier->id }}">
                        </td>
                        <td>
                            <div class="form-check">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" form="supplier-form-{{ $supplier->id }}" {{ $supplier->is_active ? 'checked' : '' }}>
                            </div>
                        </td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.suppliers.update', $supplier) }}" id="supplier-form-{{ $supplier->id }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-outline-dark btn-sm" type="submit">Update</button>
                            </form>
                            <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No suppliers yet. Add one above.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $suppliers->links() }}
</div>

<hr class="my-4">

<h2 class="h4 fw-bold mb-3">Seller Accounts</h2>
<p class="text-muted">Registered sellers who can list products on the platform.</p>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Products</th>
                    <th>Joined</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sellers as $seller)
                    <tr>
                        <td>
                            <strong>{{ $seller->name }}</strong>
                        </td>
                        <td>{{ $seller->email }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $seller->products()->count() }} products</span>
                        </td>
                        <td>{{ $seller->created_at->format('M d, Y') }}</td>
                        <td>
                            <span class="badge bg-success">Active</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No seller accounts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
