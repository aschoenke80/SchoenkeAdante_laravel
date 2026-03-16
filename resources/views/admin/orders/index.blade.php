@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Orders</h1>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ currency($order->total_price) }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="d-flex">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select form-select-sm">
                                @foreach(['pending','paid','shipped','completed','cancelled'] as $status)
                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-outline-dark btn-sm ms-2" type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $orders->links() }}
@endsection
