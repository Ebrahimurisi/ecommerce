<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'));

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', function (Request $request) {
    // تحقّق تسجيل الدخول (مؤقتًا نعيد توجيه)
    return redirect('/');
})->name('login.post');

Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

/* موارد أساسية */
Route::resource('suppliers',  SupplierController::class);
Route::resource('categories', CategoryController::class);
Route::resource('brands',     BrandController::class);
Route::resource('sizes',      SizeController::class);
Route::resource('colors',     ColorController::class);

/* المنتجات */
Route::resource('products', ProductController::class);

/* إدارة صور المنتج الإضافية */
Route::delete('products/images/{image}', [ProductController::class, 'deleteImage'])
    ->name('products.images.delete');
Route::post('products/images/{image}/set-primary', [ProductController::class, 'setPrimaryImage'])
    ->name('products.images.set_primary');

/* السلة */
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/',                [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}',  [CartController::class, 'add'])->name('add');
    Route::patch('/update/{item}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{item}',[CartController::class, 'remove'])->name('remove');
});

/* الطلبات */
Route::resource('orders', OrderController::class);
