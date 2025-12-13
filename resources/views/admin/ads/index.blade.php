@extends('admin.layouts-admin.master')

@section('title', 'Reklama Qoshish')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Reklamalar</h1>
    <p class="mb-4">Yaratilgan barcha reklamalar ro‘yxati</p>

    <div class="card shadow mb-3">
        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-2 font-weight-bold text-primary">Reklama Jadvali</h6>
            <a href="{{ route('admin.ads.create') }}" class="btn btn-primary">+ Yangi Reklama Yaratish</a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">   {{-- TO‘G‘RI RESPONSIVE KLASS --}}
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nomi</th>
                            <th>position</th>
                            <th>Rasm</th>
                            <th>Tavsif</th>
                            <th>Chegirma</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($ads as $ad)
                            <tr>
                                <td>{{ $ad->id }}</td>
                                <td>{{ $ad->name }}</td>
                                <td>{{ $ad->position }}</td>

                                <td>
                                    @if($ad->image)
                                        <img src="{{ asset('uploads/ads/'.$ad->image) }}" width="270" height="100">
                                    @else
                                        <span class="text-muted">Rasm yo‘q</span>
                                    @endif
                                </td>

                                <td>{{ $ad->description }}</td>
                                <td>{{ $ad->discount }}</td>

                                <td class="d-flex gap-2">

                                    <a href="{{ route('admin.ads.edit', $ad->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="{{ route('admin.ads.show', $ad->id) }}" class="btn btn-sm btn-info">Show</a>

                                    <form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Hozircha reklama qo‘shilmagan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $ads->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
