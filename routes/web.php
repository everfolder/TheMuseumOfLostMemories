<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PageController::class, 'welcome'])->name('welcome');

Route::get('/registation', [\App\Http\Controllers\PageController::class, 'registration'])->name('registration');
Route::post('/registation/register', [\App\Http\Controllers\UserController::class, 'register'])->name('user.register');

Route::get('/auth', [\App\Http\Controllers\PageController::class, 'auth'])->name('auth');
Route::post('/auth/login', [\App\Http\Controllers\UserController::class, 'login'])->name('user.login');
Route::post('/auth/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('user.logout');

Route::get('/artifacts', [\App\Http\Controllers\PageController::class, 'artifacts'])->name('artifacts');
Route::get('/artifacts/create', [\App\Http\Controllers\PageController::class, 'artifacts_create'])->name('artifacts.create');
Route::post('/artifacts/create/add', [\App\Http\Controllers\ArtifactController::class, 'create'])->name('artifacts.create.add');


Route::get('/admin', [\App\Http\Controllers\PageController::class, 'admin_index'])->name('admin');
