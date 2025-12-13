@extends('admin.layouts-admin.master')

@section('title', 'Reklamani tahrirlash')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Reklamani tahrirlash</h2>

   
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.ads.update', $ad->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="card p-4 shadow-sm">

        @csrf
        @method('PUT')

       
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $ad->name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="4"
                      required>{{ old('description', $ad->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Position Name</label>
            <input type="text"
                   name="Position"
                   class="form-control"
                   value="{{ old('position', $ad->position) }}"
                   required>
        </div>

       
        <div class="mb-3">
            <label class="form-label">Discount</label>
            <input type="text"
                   name="discount"
                   class="form-control"
                   value="{{ old('discount', $ad->discount) }}"
                   required>
        </div>

        
        @if($ad->image)
            <div class="mb-3">
                <label class="form-label">Hozirgi rasm</label><br>
                <img src="{{ asset('uploads/ads/'.$ad->image) }}"
                     width="250"
                     class="img-thumbnail">
            </div>
        @endif

        {{-- New Image --}}
        <div class="mb-3">
            <label class="form-label">Yangi rasm (ixtiyoriy)</label>
            <input type="file" name="image" class="form-control">
        </div>

        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">
                Saqlash
            </button>

            <a href="{{ route('admin.ads.index') }}" class="btn btn-secondary">
                Bekor qilish
            </a>
        </div>

    </form>

</div>
@endsection
