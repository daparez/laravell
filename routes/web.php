<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\informasiController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\projekController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\laporanController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [homeController::class, 'index']);
Route::get('/login', [LoginController::class, 'formLogin']);
Route::post('/login', [LoginController::class, 'loginAction'])->name('login.action');

Route::group(['admin'], function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    // route magic/resource laravel for crud
    Route::resource('informasi', informasiController::class);
    Route::resource('skill', SkillController::class);
       Route::resource('projek', projekController::class);
       
      

   
})->middleware('auth');