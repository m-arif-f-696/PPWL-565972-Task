<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/education', function () {
    return view('education');
})->name('education');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
// Route::get('/projects/dashboard', [ProjectController::class, 'dashboard'])->name('projects.dashboard');
// Route::post('/projects/restore/{id}', [ProjectController::class, 'restore'])->name('projects.restore');
// Route::delete('/projects/force-delete/{id}', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');
// Route::patch('/projects/publish/{id}', [ProjectController::class, 'publish'])->name('projects.publish');
// Route::patch('/projects/unpublish/{id}', [ProjectController::class, 'unpublish'])->name('projects.unpublish');




Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [ProjectController::class, 'dashboard'])->name('index');
        Route::get('/projects/form', function () { 
            return view('form');
        })->name('projects.form');
        Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/edit/{id}', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::delete('/projects/destroy/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::post('/projects/restore/{id}', [ProjectController::class, 'restore'])->name('projects.restore');
        Route::put('/projects/update/{id}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/force-delete/{id}', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');
        Route::patch('/projects/publish/{id}', [ProjectController::class, 'publish'])->name('projects.publish');
        Route::patch('/projects/unpublish/{id}', [ProjectController::class, 'unpublish'])->name('projects.unpublish');

    });
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';