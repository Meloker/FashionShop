<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AdminController;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $categoryId = request('category');
    $products = $categoryId ? Product::where('category_id', $categoryId)->get() : Product::all();
    return view('home', compact('products'));
})->name('home');

Route::get('/о_нас', fn() => view('about'))->name('about');
Route::get('/вопросы', fn() => view('faq'))->name('faq');
Route::get('/сервисы', fn() => view('services'))->name('services');
Route::get('/контакты', fn() => view('contact'))->name('contact');

// Аутентификация
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', [UsersController::class, 'login'])->name('login.submit');

Route::get('/register', fn() => view('register'))->name('register');
Route::post('/register', [UsersController::class, 'register'])->name('register.submit');

Route::post('/logout', [UsersController::class, 'logout'])->name('logout');

Route::post('/password/update', [\App\Http\Controllers\UsersController::class, 'updatePassword'])->name('password.update')->middleware('auth');

Route::get('/аккаунт', fn() => view('account'))->name('account')->middleware('auth');
Route::get('/корзина', [ProductsController::class, 'cart'])->name('cart')->middleware('auth');

Route::get('/product/{id}', [ProductsController::class, 'show'])->name('product.show');
Route::post('/cart/add/{product}', [ProductsController::class, 'add'])->name('cart.add')->middleware('auth');
Route::post('/product/{product}/review', [ProductsController::class, 'store'])->name('review.store')->middleware('auth');

Route::patch('/cart/{item}', [ProductsController::class, 'update'])->name('cart.update')->middleware('auth');
Route::delete('/cart/{item}', [ProductsController::class, 'destroy'])->name('cart.remove')->middleware('auth');

Route::post('/checkout', [\App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout')->middleware('auth');

Route::get('/order/{id}', [\App\Http\Controllers\OrderController::class, 'show'])->name('order.show')->middleware('auth');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users.index');
    Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
});

Route::post('/product/add', [ProductsController::class, 'product'])->name('add-product')->middleware('auth', 'admin');
Route::get('/products/{product}/edit', [ProductsController::class, 'edit'])->name('products.edit')->middleware('auth', 'admin');
Route::put('/products/{product}', [ProductsController::class, 'update_product'])->name('products.update')->middleware('auth', 'admin');
Route::delete('/products/{product}', [ProductsController::class, 'destroy_product'])->name('products.destroy')->middleware('auth', 'admin');
Route::delete('/reviews/{review}', [ProductsController::class, 'destroy_review'])->name('reviews.destroy')->middleware('auth', 'admin');
