<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('polls', \App\Http\Controllers\PollController::class);
    Route::post('/polls/{poll}/vote', [\App\Http\Controllers\VoteController::class, 'store'])->name('polls.vote');
    Route::get('/polls/{poll}/results', [\App\Http\Controllers\PollController::class, 'results'])->name('polls.results');
    Route::get('/my-history', [\App\Http\Controllers\PollController::class, 'history'])->name('polls.history');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});

require __DIR__ . '/auth.php';
