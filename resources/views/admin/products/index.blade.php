@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Products</h2>
<div class="mb-3">
    <a class="btn btn-accent" href="{{ route('admin.products.create') }}">Add Product</a>
</div>
<div class="card p-3">
    <table class="table">
        <thead>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->is_active ? 'Active' : 'Inactive' }}</td>
                <td class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-light" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                    <form method="post" action="{{ route('admin.products.destroy', $product) }}">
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
