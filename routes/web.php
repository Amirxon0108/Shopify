<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
});
Route::get('/admin1', function () {
    return view('admin.index');
    });
Route::get('/admin/charts', function () {
    return view('admin.charts');    
    })->name('admin.charts');
Route::get('/admin/404',function(){
    return view('admin.404');
})->name('admin.404');
Route::get('/admin/index', function(){
    return view('admin.index');
})->name('admin_index');
// Route::get('/admin/tables', function(){
//     return view('admin.tables');
// })->name('admin.tables');
// create
Route::get('/admin/products/create',[ProductsController::class,'create'])->name('admin.products.create');
Route::post('/admin/products/store',[ProductsController::class,'store'])->name('admin.products.store');
Route::get('/admin/tables', [ProductsController::class, 'index'])->name('admin.tables');
