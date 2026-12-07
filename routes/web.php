<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

Route::get('/', function () {
    if (auth()->user()->role === 'admin') {
        return redirect('/admin/books');
    }

    return redirect('/customer/books');
})->middleware('auth');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/books', function () {
        return view('books.index');
    });
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/books', function () {
        return view('books.customer');
    });
});
