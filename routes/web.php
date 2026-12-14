<?php

use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::patch('/users/{id}/restore', [UserController::class, 'restore'])->middleware('auth')
    ->name('users.restore');

Route::resource('roles', RoleController::class)->middleware('auth')->names('roles');
Route::resource('users', UserController::class)->middleware('auth')->names('users');
