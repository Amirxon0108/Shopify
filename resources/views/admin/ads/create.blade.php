@extends('admin.layouts-admin.master')
@section('title', 'Create')
@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Yangi Reklama Qo‘shish</h1>

    @if(session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
@endif
@if($errors->any())
<div class="alert alert-danger">
    <ul>@foreach ($errors as $e)
        <li>
            {{$e}}           
        </li>
    @endforeach </ul>
    
</div>
@endif
    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Name --}}
                <div class="mb-3">
                    <label class="form-label">Reklama nomi</label>
                    <input type="text" name="name" class="form-control" placeholder="Reklama nomi" required>
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Tavsif</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Reklama tavsifi" required></textarea>
                </div>
<div class="mb-3">
                    <label class="form-label">position</label>
                    <input type="text" name="position" class="form-control" placeholder="position nomi" required>
                </div>
               
                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Rasm</label>
                    <input type="file" name="image" class="form-control">
                </div>

                {{-- Discount --}}
                <div class="mb-3">
                    <label class="form-label">Chegirma (%)</label>
                    <input type="text" name="discount" class="form-control" placeholder="Masalan: 20%" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Saqlash
                    </button>

                    <a href="{{ route('admin.ads.index') }}" class="btn btn-secondary">
                        Orqaga
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection