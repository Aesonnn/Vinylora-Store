<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;

Route::get('/', [MainController::class, 'home'])->name('home');
Route::get('/explore', [MainController::class, 'explore'])->name('explore');
Route::get('/explore/release/{vinyl_id}', [MainController::class, 'vinylrelease'])->name('vinyl.release');
Route::get('/artist', [MainController::class, 'artist'])->name('artist.show');

Route::get('/signup', [UserController::class, 'signupForm'])->name('signup');
Route::post('/signup', [UserController::class, 'signup'])->name('signup.post');
Route::get('/login', [UserController::class, 'loginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/profile', [UserController::class, 'profile'])->name('profile')->middleware('auth');

Route::post('/addToCart', [MainController::class, 'addToCart'])->name('cart.add')->middleware('auth');
Route::post('/addVinylToCart', [MainController::class, 'addVinylToCart'])->name('cart.add.vinyl')->middleware('auth');
Route::get('/cart', [MainController::class, 'cart'])->name('cart')->middleware('auth');

Route::get('/explore/search', fn () => redirect()->route('explore'))->name('explore.search');
Route::get('/createListing', fn () => redirect()->route('home'))->name('listing.create');
Route::delete('/cart/{cartItemId}', fn () => redirect()->route('cart'))->name('cart.remove');
Route::post('/profile/avatar', fn () => redirect()->route('profile'))->name('avatar.upload');
Route::post('/profile/avatar/delete', fn () => redirect()->route('profile'))->name('avatar.delete');
