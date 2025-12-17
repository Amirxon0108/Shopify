@extends('admin.layouts-admin.master')
@section('title','Products Table')
@section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Produktlar</h1>
                    <p class="mb-4">Xar hil turdagi productlar mavjud</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-3">
                        <div class="card-header py-3">
                            <h6 class="m-2 font-weight-bold text-primary">DataTables Example</h6>
                           
                        <span><a style="margin-left:400px; "href="{{route('admin.products.create')}}"  class="btn btn-primary">Yangi Product qo'shish</a></span>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                            <div class="alert alert-success">{{session('success')}} </div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                  <table class="table table-bordered">
    <thead>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>description</th>
            <th>price</th>
            <th>image</th>
            <th>brand</th>
            <th>category</th>
            <th>popularity</th>
            <th>created_at</th>
            <th>updated_at</th>
            <th>actions</th>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>description</th>
            <th>price</th>
            <th>image</th>
            <th>brand</th>
            <th>category</th>
            <th>popularity</th>
            <th>created_at</th>
            <th>updated_at</th>
            <th>actions</th>
        </tr>
    </tfoot>
    <tbody>
        @if($products->count() > 0)
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <img src="{{ asset('uploads/products/' . $product->image) }}" alt="Image" width="50">
                    </td>
                    <td>{{ $product->brand }}</td>
                    <td>{{ $product->category }}</td>
                    <td>{{ $product->popularity }}</td>
                    <td>{{ $product->created_at }}</td>
                    <td>{{ $product->updated_at }}</td>
                    <td>
                        <a href="{{route('admin.products.edit', $product->id)}}" class="btn btn-sm btn-info">Edit</a>
                        <a href="{{route('admin.products.show', $product->id)}}" class="btn btn-sm btn-warning">Show</a>
                       <form action="{{route('admin.products.destroy', $product->id)}}"   method="POST">
                        @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="11" class="text-center py-4">Hozircha mahsulot yo'q.</td>
            </tr>
        @endif
    </tbody>
</table>
<div class="mt-3">
    {{$products->links()}}
</div>

                              
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

           @endsection