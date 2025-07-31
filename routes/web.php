<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); // views/home.blade.php
});

Route::get('/cart', function () {
    return view('cart');
});


Route::get('/contact', function () {
    return view('contact');
});


Route::get('/fav', function () {
    return view('fav');
});

Route::get('/form', function () {
    return view('form');
});

Route::get('/account', function () {
    return view('account');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/loginform', function () {
    return view('loginform');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/user', function () {
    return view('user');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
