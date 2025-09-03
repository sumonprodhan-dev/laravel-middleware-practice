<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthDemoMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/public', [HomeController::class, 'publicmassage'])->name('home')->middleware('sumon');

// Route::get('/private', [HomeController::class, 'privatemassage'])->middleware('auth')->name('private')->middleware('auth');

// Route::get('/secret', [HomeController::class, 'secretmassage'])->middleware('auth')->name('secret')->middleware('auth');

route::middleware(['sumon'])->group(function(){
    route::get('/private', [HomeController::class, 'privatemassage'])->name('private');
    route::get('/secret', [HomeController::class, 'secretmassage'])->name('secret');
});

route::get('/download', [HomeController::class, 'download'])->name('download')->middleware('throttle:2,1', 'sumon');