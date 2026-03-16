@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Categories</h1>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Add Category</h5>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Category name" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="description" class="form-control" placeholder="Description">
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100" type="submit">Create</button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>
                        <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" form="category-form-{{ $category->id }}" required>
                    </td>
                    <td>
                        <input type="text" name="description" value="{{ $category->description }}" class="form-control form-control-sm" form="category-form-{{ $category->id }}">
                    </td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.categories.update', $category) }}" id="category-form-{{ $category->id }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-outline-dark btn-sm" type="submit">Update</button>
                        </form>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $categories->links() }}
@endsection
