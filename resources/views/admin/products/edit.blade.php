@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Edit Product</h2>
<div class="card p-3">
    <form method="post" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($product->category_id === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Min Stock</label>
                <input type="number" name="min_stock" class="form-control" value="{{ $product->min_stock }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
                @if($product->image_path)
                    <small class="text-muted">Current: {{ $product->image_path }}</small>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Active</label>
                <select name="is_active" class="form-select">
                    <option value="1" @selected($product->is_active)>Yes</option>
                    <option value="0" @selected(!$product->is_active)>No</option>
                </select>
            </div>
        </div>
        <button class="btn btn-accent mt-3" type="submit">Update</button>
    </form>
</div>
@endsection
