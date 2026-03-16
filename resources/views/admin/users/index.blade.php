@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Users</h1>

<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Add New User</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="Full name" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 chars" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-select" required>
                        <option value="customer">Customer</option>
                        <option value="seller">Seller</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-dark w-100 d-block" type="submit">Add User</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <select name="role" class="form-select form-select-sm d-inline" style="width: 150px;">
                                @foreach(['admin','seller','customer'] as $role)
                                    <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-outline-dark btn-sm" type="submit">Save</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit" {{ $user->id === auth()->id() ? 'disabled' : '' }}>Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<div class="mt-3">
    {{ $users->links() }}
</div>
@endsection
