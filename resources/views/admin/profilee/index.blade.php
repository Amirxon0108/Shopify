



@extends('admin.layouts-admin.master')

@section('content')


<div class="container mt-4">
    <h2 class="mb-4">Product Details</h2>

    <div class="card p-6">
        <div class="row">
            <!-- Xato xabarlari -->
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none;" id="errorAlert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <div id="errorContent"></div>
                </div>
                
                <!-- Muvaffaqiyat xabari -->
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="display: none;" id="successAlert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <div id="successContent">Profil muvaffaqiyatli tahrirlandi!</div>
                </div>

                <form id="profileForm" method="POST" action="update_profile.php" enctype="multipart/form-data">
                    
                  
                    <!-- Ism -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Ism</label>
                        <input type="text" class="form-control" value="{{ $user->name; }}" id="name" name="name" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{$user->email}}" id="email" name="email" required>
                    </div>

                    <!-- Telefon -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">Parol</label>
                        <input type="tel" class="form-control" value="{{$user->password}}" id="phone" name="phone">
                    </div>

                    <!-- Bio -->
                    

                    <!-- Tugmalar -->
                    <div class="d-flex gap-2">
                        <form action="">
                        <button type="submit" class="btn btn-primary">
                            Saqlash
                        </button>
                        </form>
                        <form action="">
                        <button type="reset" class="btn btn-secondary">
                            Bekor qilish
                        </button>
                        </form>
                        <a href="index.php" class="btn btn-outline-secondary ms-auto">
                            Orqaga qaytish
                        </a>
                    </div>
                </form>
</div>
        </div>
    </div>
</div>


@endsection