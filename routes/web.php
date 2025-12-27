<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Models\Product;
use App\Http\Controllers\AdsController;
use App\Models\Ads;
use App\Http\Controllers\CartController;

Route::get('/', function () {
   // 1. Ham juice, ham fruitlarni bitta massivga olish
$fj_product = Product::whereIn('category', ['juices', 'fruit'])
    ->take(30)
    ->get();

// 2. Faqat 'juices' kategoriyasidagilarni olingan ma'lumot ichidan ajratib olish
$j_product = $fj_product->where('category', 'juices')->take(30);
    $r_ad=Ads::where('position','reklama')->take(2)->get();
    $most_popullar=Product::orderBy('popularity','desc')->take(12)->get();
    $best_sellers = Product::inRandomOrder()->take(12)->get();
    $n_product = Product::InRandomOrder()->take(6)->get();
    $products = Product::paginate(30); 
    $ads = Ads::paginate(3);

    return view('index', compact('products', 'ads', 'best_sellers','most_popullar','n_product','r_ad','fj_product','j_product'));
})->name('HOME');

// Admin panel
// Route::prefix('admin')->name('admin.')->group(function () {
 
// });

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



Route::prefix("dashboard")->name('admin.')->middleware('auth')->group(function(){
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
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('products', ProductsController::class);
    Route::resource('ads', AdsController::class);
});




require __DIR__.'/auth.php';

Route::post('/add-to-cart/{id}',[CartController::class, 'addToCart'])->name('cart.add');
Route::post('/remove-from-cart/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');

// Route::prefix('dashboard')->name('adminn.   ')->middlewere('auth')->group(function(){
//     Route::get('/',[ProfileController::class, 'index'])->name('profilee');
// });