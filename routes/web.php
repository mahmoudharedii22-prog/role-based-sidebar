<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'middleware' => ['IsAdmin']], function () {
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('admin.dashboard');
    Route::get('/show-users', [DashboardController::class, 'users'])->name('users.show');
});

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register.show');
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::get('/', [SessionController::class, 'create'])->middleware('RedirectIfAuth')->name('login');
Route::post('/', [SessionController::class, 'store']);
Route::post('/logout', [SessionController::class, 'delete'])->name('logout');
Route::get('/home', [RegisteredUserController::class, 'show'])->middleware('IsUser')->name('user.home');
