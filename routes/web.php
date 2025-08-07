<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ProductImageController;

Route::middleware(['auth'])->group(function () {
    Route::resource('/products', ProductController::class);
});

Route::resource('products', ProductController::class);

Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/products/{id}/images', [ProductController::class, 'images'])->name('products.images');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/password/forgot', [ForgotPasswordController::class, 'forgotPasswordForm'])->name('password.forgot');
Route::post('/password/forgot', [ForgotPasswordController::class, 'forgotPasswordFormPost'])->name('password.forgot.post');
Route::get('/password/forgot{token}', [ForgotPasswordController::class, 'showlinkForm'])->name('password.forgot.link');
Route::post('/password/email', [ForgotPasswordController::class, 'resetPassword'])->name('password.forgot.link.submit');

Route::post('/product-images/{image}/replace', [ProductImageController::class, 'replace'])->name('product-images.replace');


require __DIR__.'/auth.php';
