<?php

use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Models\Education;
use App\Models\Experience;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/experience', fn () => view('experience', [
    'experiences' => Experience::orderByDesc('start_year')->get(),
]))->name('experience');

Route::get('/education', fn () => view('education', [
    'educations' => Education::orderByDesc('start_year')->get(),
]))->name('education');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
 ->middleware('throttle:contact')
 ->name('contact.store');

// Resource create sebelum slug agar tidak bertabrakan dengan /projects/create
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.detail');
Route::resource('projects', ProjectController::class)->except(['create', 'show']);

Route::middleware('auth')->prefix('projects/{project}/gallery')->name('projects.gallery.')->group(function () {
    Route::get('/', [ProjectGalleryController::class, 'index'])->name('index');
    Route::post('/', [ProjectGalleryController::class, 'store'])->name('store');
    Route::put('{image}', [ProjectGalleryController::class, 'update'])->name('update');
    Route::delete('{image}', [ProjectGalleryController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [ProjectController::class, 'dashboard'])->name('index');
        Route::get('/projects/form', [ProjectController::class, 'create'])->name('projects.form');
        Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/edit/{project}', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::delete('/projects/destroy/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::post('/projects/restore/{id}', [ProjectController::class, 'restore'])->name('projects.restore');
        Route::put('/projects/update/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/force-delete/{id}', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');
        Route::patch('/projects/publish/{id}', [ProjectController::class, 'publish'])->name('projects.publish');
        Route::patch('/projects/unpublish/{id}', [ProjectController::class, 'unpublish'])->name('projects.unpublish');
        Route::get('contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
