<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - {{ config('app.name', 'Shop') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar-link {
            display: block;
            padding: 8px 12px;
            border-radius: 8px;
            color: #1b2d5c;
            text-decoration: none;
        }
        .sidebar-link:hover {
            background: #f0f3ff;
        }
    </style>
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 bg-white min-vh-100 border-end p-3">
            <h5 class="fw-bold">{{ auth()->user()->isAdmin() ? 'Admin Panel' : 'Sellers Dashboard' }}</h5>
            <nav class="mt-4">
                <a class="sidebar-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="sidebar-link" href="{{ route('admin.products.index') }}">Products</a>
                @if(auth()->user()->isAdmin())
                    <a class="sidebar-link" href="{{ route('admin.categories.index') }}">Categories</a>
                    <a class="sidebar-link" href="{{ route('admin.suppliers.index') }}">Suppliers</a>
                    <a class="sidebar-link" href="{{ route('admin.orders.index') }}">Orders</a>
                    <a class="sidebar-link" href="{{ route('admin.deliveries.index') }}">Deliveries</a>
                    <a class="sidebar-link" href="{{ route('admin.users.index') }}">Users</a>
                    <a class="sidebar-link" href="{{ route('admin.promotions.index') }}">Promotions</a>
                    <a class="sidebar-link" href="{{ route('admin.notifications.index') }}">Notifications</a>
                    <a class="sidebar-link" href="{{ route('admin.reports.index') }}">Reports</a>
                    <a class="sidebar-link" href="{{ route('admin.settings.index') }}">Settings</a>
                @else
                    <a class="sidebar-link" href="{{ route('seller.deliveries.index') }}">Deliveries</a>
                @endif
                <hr>
                <a class="sidebar-link" href="{{ route('home') }}">Back to Store</a>
            </nav>
        </aside>
        <main class="col-md-10 p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
