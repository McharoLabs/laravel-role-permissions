<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::post('/login', 'login')->name('login');
    Route::post('/register', 'register')->name('register');
    Route::get('login', 'showLogin')->name('show.login');
    Route::get('register', 'showRegister')->name('show.register');
});

Route::middleware('auth')->controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home.index');
});


Route::middleware('auth')->controller(PermissionController::class)->group(function () {
    Route::get('/permissions', 'index')->name('permissions.index');
    Route::get('/permissions/create', 'create')->name('permissions.create');

    Route::post('/permissions/create', 'store')->name('permissions.store');
    Route::delete('/permissions/{permission}', 'destroy')->name('permissions.destroy');
    Route::get('/permissions/{id}/edit', 'edit')->name('permissions.edit');
    Route::put('/permissions/{id}', 'update')->name('permissions.update');
});

Route::middleware('auth')->controller(RoleController::class)->group(function () {
    Route::get('/roles', 'index')->name('roles.index');
    Route::get('/roles/create', 'create')->name('roles.create');
    Route::get('/roles/{role}/edit', 'edit')->name('roles.edit');
    Route::post('/roles/create', 'store')->name('roles.store');
    Route::delete('/roles/{role}', 'destroy')->name('roles.destroy');
    Route::put('/roles/{role}', 'update')->name('roles.update');
});


Route::middleware('auth')->controller(ArticleController::class)->group(function () {
    Route::get('/articles', 'index')->name('articles.index');
    Route::get('/articles/create', 'create')->name('articles.create');
    Route::post('/articles', 'store')->name('articles.store');
    Route::get('/articles/{article}', 'show')->name('articles.show');
    Route::get('/articles/{article}/edit', 'edit')->name('articles.edit');
    Route::put('/articles/{article}', 'update')->name('articles.update');
    Route::delete('/articles/{article}', 'destroy')->name('articles.destroy');
});


Route::middleware('auth')->controller(UserController::class)->group(function () {
    Route::get('/users', 'index')->name('users.index');
    Route::get('/users/create', 'create')->name('users.create');
    Route::post('/users', 'store')->name('users.store');
    Route::get('/users/{user}', 'show')->name('users.show');
    Route::get('/users/{user}/edit', 'edit')->name('users.edit');
    Route::put('/users/{user}', 'update')->name('users.update');
    Route::delete('/users/{user}', 'destroy')->name('users.destroy');
});