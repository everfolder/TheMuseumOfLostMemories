<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PageController::class, 'welcome'])->name('welcome');

Route::get('/user/{user}', [\App\Http\Controllers\UserController::class, 'user_profile'])->name('user.profile');

Route::get('/registation', [\App\Http\Controllers\PageController::class, 'registration'])->name('registration');
Route::post('/registation/register', [\App\Http\Controllers\UserController::class, 'register'])->name('user.register');

Route::get('/auth', [\App\Http\Controllers\PageController::class, 'auth'])->name('auth');
Route::post('/auth/login', [\App\Http\Controllers\UserController::class, 'login'])->name('user.login');
Route::post('/auth/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('user.logout');

Route::get('/artifacts', [\App\Http\Controllers\PageController::class, 'artifacts'])->name('artifacts');
Route::get('/artifacts/create', [\App\Http\Controllers\PageController::class, 'artifacts_create'])->name('artifacts.create');
Route::post('/artifacts/create/add', [\App\Http\Controllers\ArtifactController::class, 'create'])->name('artifacts.create.add');
Route::get('/artifacts/chestOfMemories', [\App\Http\Controllers\ArtifactController::class, 'chest'])->name('artifacts.chest');
Route::get('/artifacts/chtonolet', [\App\Http\Controllers\ArtifactController::class, 'chrono'])->name('artifacts.chrono');
Route::get('/artifacts/memoriesRoom', [\App\Http\Controllers\ArtifactController::class, 'memories_room'])->name('artifacts.memories');
Route::get('/artifacts/{artifact}', [\App\Http\Controllers\ArtifactController::class, 'artifact_page'])->name('artifacts.page');

Route::get('/admin', [\App\Http\Controllers\PageController::class, 'admin_index'])->name('admin');
Route::put('/admin/update/artifact/{artifact}', [\App\Http\Controllers\ArtifactController::class, 'update'])->name('admin.artifact.update');
Route::delete('/admin/delete/artifact/{artifact}', [\App\Http\Controllers\ArtifactController::class, 'destroy'])->name('admin.artifact.delete');
Route::put('/admin/update/user/{user}', [\App\Http\Controllers\UserController::class, 'update_profile'])->name('admin.user.update');
Route::delete('/admin/delete/user/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('admin.user.delete');

Route::get('/tutor', [\App\Http\Controllers\PageController::class, 'tutor_index'])->name('tutor');
Route::put('/tutor/hide/{artifact}', [\App\Http\Controllers\ArtifactController::class, 'hide_artifact'])->name('tutor.hide.artifact');
Route::delete('/tutor/delete/{artifact}', [\App\Http\Controllers\ArtifactController::class, 'delete_artifact'])->name('tutor.hide.artifact');
