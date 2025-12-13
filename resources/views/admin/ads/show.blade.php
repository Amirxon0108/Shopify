@extends('admin.layouts-admin.master')
@section('title', 'Show ')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Product Details</h2>

    <div class="card p-6">
        <div class="row">
            <div class="col-md-3">
                <img src="{{ asset('uploads/ads/'.$ad->image) }}" class="img-fluid rounded" alt="Product Image">
            </div>
            <div class="col-md-8">
                <br>
                <p><strong>Name:</strong>{{$ad->name}}</p>
                <p><strong>Name:</strong>{{$ad->position}}</p>
                <p><strong>Description:</strong>{{$ad->description}}</p>
                <p><strong>Discount:</strong>{{$ad->discount}}</p>
                <a href="{{route('admin.ads.edit' ,$ad->id)}}"  class="btn btn-secondary">edit</a>
                <a href="{{route('admin.ads.index')}}"  class="btn btn-secondary">Orqaga</a>
</div>
</div>
</div>
</div>
                @endsection