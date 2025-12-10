@extends('admin.layouts-admin.master') {{-- header & footer ulanadigan layouting bo‘lsa --}}
@section('title', 'Add Product')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="mb-4 text-center">Create New Product</h2>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                {{-- Name --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Product name" required>
                </div>

                {{-- Price --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" placeholder="Price" required>
                </div>

                {{-- Description --}}
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Product description" required></textarea>
                </div>

                {{-- Image Upload --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                {{-- Brand --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Brand</label>
                    <select name="brand" class="form-select" required>
                        <option selected disabled>Select brand</option>
                        <option value="Apple">Apple</option>
                        <option value="Samsung">Samsung</option>
                        <option value="Lenovo">Lenovo</option>
                        <option value="HP">HP</option>
                    </select>
                </div>

                {{-- Category --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option selected disabled>Select category</option>
                        <option value="Phone">Phone</option>
                        <option value="Laptop">Laptop</option>
                        <option value="Watch">Watch</option>
                        <option value="TV">TV</option>
                    </select>
                </div>

                {{-- Popularity --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Popularity</label>
                    <input type="number" name="popularity" class="form-control" placeholder="0-100 rating" min="0" max="100">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">Add Product</button>
        </form>
    </div>
</div>
@endsection
