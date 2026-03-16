@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Delivery Management</h1>
<p class="text-muted mb-4">Manage deliveries for orders containing your products</p>

@if($pendingOrders->count() > 0)
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Create Delivery for Pending Orders</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('seller.deliveries.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Order *</label>
                    <select name="order_id" class="form-select" required>
                        <option value="">Select order</option>
                        @foreach($pendingOrders as $order)
                            <option value="{{ $order->id }}">
                                Order #{{ $order->id }} - {{ $order->user->name }} ({{ currency($order->total_price) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Carrier</label>
                    <select name="carrier" class="form-select">
                        <option value="">Select carrier</option>
                        <option value="FedEx">FedEx</option>
                        <option value="UPS">UPS</option>
                        <option value="USPS">USPS</option>
                        <option value="DHL">DHL</option>
                        <option value="Local Courier">Local Courier</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tracking Number</label>
                    <input type="text" name="tracking_number" class="form-control" placeholder="Optional">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-control" placeholder="Optional">
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-dark d-block w-100" type="submit">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>
@else
<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle"></i> No pending orders requiring delivery at this time.
</div>
@endif

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Your Deliveries</h5>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Carrier</th>
                    <th>Tracking</th>
                    <th>Status</th>
                    <th>Shipped</th>
                    <th>Delivered</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($deliveries as $delivery)
                    <tr>
                        <td><strong>#{{ $delivery->order_id }}</strong></td>
                        <td>{{ $delivery->order->user->name ?? 'N/A' }}</td>
                        <td>
                            <select name="carrier" class="form-select form-select-sm" form="delivery-form-{{ $delivery->id }}">
                                <option value="">None</option>
                                <option value="FedEx" @selected($delivery->carrier === 'FedEx')>FedEx</option>
                                <option value="UPS" @selected($delivery->carrier === 'UPS')>UPS</option>
                                <option value="USPS" @selected($delivery->carrier === 'USPS')>USPS</option>
                                <option value="DHL" @selected($delivery->carrier === 'DHL')>DHL</option>
                                <option value="Local Courier" @selected($delivery->carrier === 'Local Courier')>Local Courier</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="tracking_number" value="{{ $delivery->tracking_number }}" class="form-control form-control-sm" form="delivery-form-{{ $delivery->id }}" placeholder="Tracking #">
                        </td>
                        <td>
                            <select name="status" class="form-select form-select-sm" form="delivery-form-{{ $delivery->id }}">
                                <option value="pending" @selected($delivery->status === 'pending')>Pending</option>
                                <option value="in_transit" @selected($delivery->status === 'in_transit')>In Transit</option>
                                <option value="out_for_delivery" @selected($delivery->status === 'out_for_delivery')>Out for Delivery</option>
                                <option value="delivered" @selected($delivery->status === 'delivered')>Delivered</option>
                                <option value="failed" @selected($delivery->status === 'failed')>Failed</option>
                            </select>
                        </td>
                        <td>
                            @if($delivery->shipped_at)
                                <small>{{ $delivery->shipped_at->format('M d, Y') }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($delivery->delivered_at)
                                <small>{{ $delivery->delivered_at->format('M d, Y') }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('seller.deliveries.update', $delivery) }}" id="delivery-form-{{ $delivery->id }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-outline-dark btn-sm" type="submit">Update</button>
                            </form>
                            <form method="POST" action="{{ route('seller.deliveries.destroy', $delivery) }}" class="d-inline" onsubmit="return confirm('Delete this delivery?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No deliveries yet for your products.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $deliveries->links() }}
</div>
@endsection
