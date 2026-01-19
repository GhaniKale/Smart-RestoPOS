@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Categories</h2>
<div class="card p-3 mb-4">
    <form method="post" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Category name" required>
            </div>
            <div class="col-md-3">
                <select name="is_active" class="form-select">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-accent w-100" type="submit">Add Category</button>
            </div>
        </div>
    </form>
</div>

<div class="card p-3">
    <table class="table">
        <thead>
        <tr>
            <th>Name</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            <tr>
                <td>
                    <form method="post" action="{{ route('admin.categories.update', $category) }}" class="d-flex gap-2">
                        @csrf
                        @method('put')
                        <input type="text" name="name" class="form-control form-control-sm" value="{{ $category->name }}" required>
                        <select name="is_active" class="form-select form-select-sm">
                            <option value="1" @selected($category->is_active)>Active</option>
                            <option value="0" @selected(!$category->is_active)>Inactive</option>
                        </select>
                        <button class="btn btn-sm btn-outline-light" type="submit">Save</button>
                    </form>
                </td>
                <td>{{ $category->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <form method="post" action="{{ route('admin.categories.destroy', $category) }}">
                        @csrf
                        @method('delete')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
