@extends('admin.layouts-admin.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Product</h2>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <!-- Name & Price -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control" required>
            </div>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
        </div>

        <!-- Brand, Category & Popularity -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Brand</label>
                <input type="text" name="brand" value="{{ $product->brand }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <input type="text" name="category" value="{{ $product->category }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Popularity</label>
                <input type="number" name="popularity" value="{{ $product->popularity }}" class="form-control">
            </div>
        </div>

        <!-- Image -->
        <div class="mb-4">
            <label class="form-label">Current Image</label><br>
            @if($product->image)
                <img src="{{ asset('uploads/products/' . $product->image) }}" width="250" class="rounded mb-2">
            @else
                <p>No image uploaded</p>
            @endif
            <input type="file" name="image" class="form-control">
        </div>
     

        <!-- Buttons -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Save Changes</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection
