<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ShowLogin;
use App\Http\Controllers\Auth\StoreLogin;
use App\Http\Controllers\Auth\ShowRegister;
use App\Http\Controllers\Auth\StoreRegister;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShowProfileController;
use App\Http\Controllers\StoreUserController;
use App\Http\Controllers\DeleteUserController;

Route::get('/teste', function () {
    return view('welcome');
});

Route::get('/login', [App\Http\Controllers\Auth\ShowLogin::class, 'showLogin'])-> name('show.Login');
Route::post('/login', [App\Http\Controllers\Auth\StoreLogin::class, 'storeLogin'])-> name('store.Login');
Route::get('/register', [App\Http\Controllers\Auth\ShowRegister::class, 'showRegister'])-> name('show.Register');
Route::post('/register', [App\Http\Controllers\Auth\StoreRegister::class, 'storeRegister'])-> name('store.Register');
Route::get('/logout', [App\Http\Controllers\Auth\LogoutController::class, 'logout'])-> name('logout');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])-> middleware('auth')-> name('home');
Route::get('/profile', [App\Http\Controllers\ShowProfileController::class, 'showProfile'])-> name('show.Profile');
Route::put('/user/{id}', [App\Http\Controllers\StoreUserController::class, 'storeUserLogin'])-> middleware('auth')->name('store.Profile');
Route::delete('/user/{id}', [App\Http\Controllers\DeleteUserController::class, 'deleteUser'])-> middleware('auth')->name('delete.User');