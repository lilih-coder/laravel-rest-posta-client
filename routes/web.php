<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitiesController;
use App\Http\Controllers\CountiesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('counties.index');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/counties', [CountiesController::class, 'index'])->name('counties.index');
Route::get('/counties/create', [CountiesController::class, 'create'])
    ->middleware('api.token')->name('counties.create');
Route::post('/counties', [CountiesController::class, 'store'])
    ->middleware('api.token')->name('counties.store');
Route::get('/counties/{id}/edit', [CountiesController::class, 'edit'])
    ->middleware('api.token')->name('counties.edit');
Route::put('/counties/{id}', [CountiesController::class, 'update'])
    ->middleware('api.token')->name('counties.update');
Route::delete('/counties/{id}', [CountiesController::class, 'destroy'])
    ->middleware('api.token')->name('counties.destroy');
Route::get('/counties/{id}', [CountiesController::class, 'show'])->name('counties.show');

Route::get('/cities', [CitiesController::class, 'index'])->name('cities.index');
Route::get('/cities/create', [CitiesController::class, 'create'])
    ->middleware('api.token')->name('cities.create');
Route::post('/cities', [CitiesController::class, 'store'])
    ->middleware('api.token')->name('cities.store');
Route::get('/cities/{id}/edit', [CitiesController::class, 'edit'])
    ->middleware('api.token')->name('cities.edit');
Route::put('/cities/{id}', [CitiesController::class, 'update'])
    ->middleware('api.token')->name('cities.update');
Route::delete('/cities/{id}', [CitiesController::class, 'destroy'])
    ->middleware('api.token')->name('cities.destroy');
Route::get('/cities/{id}', [CitiesController::class, 'show'])->name('cities.show');
