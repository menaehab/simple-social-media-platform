<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('groups', GroupController::class)->middleware('auth');

Route::post('messages/{group}/store', [MessageController::class, 'store'])->name('messages.store')->middleware('auth');

Route::delete('messages/{message}/destroy', [MessageController::class, 'destroy'])->name('messages.destroy')->middleware('auth');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile')->middleware('auth');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

require __DIR__.'/auth.php';
