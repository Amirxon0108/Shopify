<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;

Route::get('/', function () {
    return view('index');
});

// Admin panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function() { return view('admin.index'); })->name('index');
    Route::get('/charts', function() { return view('admin.charts'); })->name('charts');
    Route::get('/404', function() { return view('admin.404'); })->name('404');
    

    // Products CRUD
    Route::resource('products', ProductsController::class);
});
