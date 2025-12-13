@extends('admin.layouts-admin.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Product Details</h2>

    <div class="card p-6">
        <div class="row">
            <div class="col-md-4">
                <img src="{{ asset('uploads/products/' . $product->image) }}" class="img-fluid rounded" alt="Product Image">
            </div>
            <div class="col-md-2">
                <h4>{{ $product->name }}</h4>

                <p><strong>Description:</strong> {{ $product->description }}</p>
                <p><strong>Price:</strong> ${{ $product->price }}</p>
                <p><strong>Brand:</strong> {{ $product->brand }}</p>
                <p><strong>Category:</strong> {{ $product->category }}</p>
                <p><strong>Popularity:</strong> {{ $product->popularity }}</p>
                <p><strong>Created:</strong> {{ $product->created_at }}</p>
                <p><strong>Updated:</strong> {{ $product->updated_at }}</p>

                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection
