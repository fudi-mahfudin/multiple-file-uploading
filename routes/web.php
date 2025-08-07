<?php

use App\Http\Controllers\VideoDestroyController;
use App\Http\Controllers\VideoFileStoreController;
use App\Http\Controllers\VideoStoreController;
use App\Http\Controllers\VideoUpdateController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::post('/videos', VideoStoreController::class)->name('videos.store');
    Route::patch('/videos/{video}', VideoUpdateController::class)->name('videos.update');
    Route::post('/videos/{video}/file', VideoFileStoreController::class)->name('videos.file.store');
    Route::delete('/videos/{video}', VideoDestroyController::class)->name('videos.destroy');
});
require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
