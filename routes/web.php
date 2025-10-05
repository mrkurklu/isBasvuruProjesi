<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\UserInfoController;
use App\Http\Controllers\Admin\UserController;

// Anasayfa için örnek bir rota
Route::get('/', function () {
    return view('welcome');
});

// Kullanıcı Form Rotaları
Route::get('/user/info', [UserInfoController::class, 'create'])->name('user.info.create');
Route::post('/user/info', [UserInfoController::class, 'store'])->name('user.info.store');

// Admin Dil Yönetimi Rotaları
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('languages', LanguageController::class);
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
