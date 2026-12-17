<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\VolleyballPostController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.posts.index'))->name('dashboard');
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::resource('posts', VolleyballPostController::class)->except(['show']);
    });
