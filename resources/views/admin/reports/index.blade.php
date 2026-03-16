@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Reports & Analytics</h1>
    <form method="GET" class="d-flex gap-2">
        <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="7" @selected($period == '7')>Last 7 Days</option>
            <option value="30" @selected($period == '30')>Last 30 Days</option>
            <option value="90" @selected($period == '90')>Last 90 Days</option>
            <option value="365" @selected($period == '365')>Last Year</option>
        </select>
    </form>
</div>

<!-- Stats Overview -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Revenue</h6>
                <h3 class="fw-bold text-success">{{ currency($totalRevenue) }}</h3>
                <small class="text-muted">Last {{ $period }} days</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Orders</h6>
                <h3 class="fw-bold">{{ $totalOrders }}</h3>
                <small class="text-muted">{{ $completedOrders }} completed</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Pending Orders</h6>
                <h3 class="fw-bold text-warning">{{ $pendingOrders }}</h3>
                <small class="text-muted">{{ $cancelledOrders }} cancelled</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">New Customers</h6>
                <h3 class="fw-bold text-primary">{{ $newCustomers }}</h3>
                <small class="text-muted">Last {{ $period }} days</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Daily Sales Chart -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Sales Trend</h5>
            </div>
            <div class="card-body">
                @if($dailySales->count() > 0)
                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                                <th>Graph</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $maxSale = $dailySales->max('total') ?: 1; @endphp
                            @foreach($dailySales as $day)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($day->date)->format('M d') }}</td>
                                    <td>{{ $day->orders }}</td>
                                    <td>{{ currency($day->total) }}</td>
                                    <td style="width: 40%;">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-success" style="width: {{ ($day->total / $maxSale) * 100 }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <p class="text-muted text-center py-4">No sales data for this period.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Order Status -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Order Status Distribution</h5>
            </div>
            <div class="card-body">
                @php
                    $statusColors = [
                        'pending' => 'warning',
                        'paid' => 'info',
                        'shipped' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    ];
                    $statusTotal = array_sum($orderStatuses) ?: 1;
                @endphp
                @forelse($orderStatuses as $status => $count)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-capitalize">{{ $status }}</span>
                            <span>{{ $count }} ({{ round(($count / $statusTotal) * 100) }}%)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-{{ $statusColors[$status] ?? 'secondary' }}" style="width: {{ ($count / $statusTotal) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">No orders in this period.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Top Products -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Top Selling Products</h5>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Sold</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $product)
                            <tr>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    <small class="text-muted d-block">{{ currency($product->price) }}</small>
                                </td>
                                <td><span class="badge bg-success">{{ $product->total_sold }}</span></td>
                                <td>
                                    @if($product->stock <= 5)
                                        <span class="badge bg-danger">{{ $product->stock }}</span>
                                    @elseif($product->stock <= 10)
                                        <span class="badge bg-warning">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $product->stock }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No sales data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sales by Category -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Sales by Category</h5>
            </div>
            <div class="card-body">
                @php $categoryTotal = $salesByCategory->sum('total') ?: 1; @endphp
                @forelse($salesByCategory as $category)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ $category->name }}</span>
                            <span>{{ currency($category->total) }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: {{ ($category->total / $categoryTotal) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">No category sales data.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Low Stock Alert -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Low Stock Alert</h5>
                <span class="badge bg-danger">{{ $lowStockProducts->count() }} items</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>
                                    @if($product->stock <= 5)
                                        <span class="badge bg-danger">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ $product->stock }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">All products are well stocked!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Orders</h5>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->user->name ?? 'N/A' }}</td>
                                <td>{{ currency($order->total_price) }}</td>
                                <td>
                                    @php
                                        $statusClass = match($order->status) {
                                            'completed' => 'success',
                                            'shipped' => 'primary',
                                            'paid' => 'info',
                                            'cancelled' => 'danger',
                                            default => 'warning',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
