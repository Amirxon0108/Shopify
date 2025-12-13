<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Models\Product;
use App\Http\Controllers\AdsController;
use App\Models\Ads;


Route::get('/', function () {
    $products = Product::paginate(12); 
    $ads = Ads::paginate(3);

    return view('index', compact('products', 'ads'));
})->name('HOME');

// Admin panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function() { return view('admin.index'); })->name('index');
    Route::get('/charts', function() { return view('admin.charts'); })->name('charts');
    Route::get('/404', function() { return view('admin.404'); })->name('404');
    Route::get('/login', function() {return view('admin.login');})->name('login');
    Route::get('/blank', function() {return view('admin.blank');})->name('blank');
    Route::get('/register', function() { return view('admin.register');})->name('register');
    Route::get('/forgot-password', function() { return view('admin.forgot-password');})->name('forgot-password');
    // Route::get('/ads' , function(){ return view('admin.ads');})->name('Reklama')';
    // Route::get('/ads', function() { return view('admin.ads.index');})->name('index');
    // Products CRUD
    Route::resource('products', ProductsController::class);
    Route::resource('ads', AdsController::class);
});
