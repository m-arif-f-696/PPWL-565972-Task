<?php

use App\Http\Controllers\CategoryAdminController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceAdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillAdminController;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featured = Cache::remember('portfolio.featured', 1800, fn () => Project::published()
        ->with('category')
        ->latest()
        ->take(6)
        ->get()
        ->map(fn (Project $project) => [
            'title' => $project->title,
            'slug' => $project->slug,
            'description' => $project->description,
            'tech' => $project->tech,
            'thumbnail' => $project->thumbnail,
            'project_date' => $project->project_date ? \Illuminate\Support\Carbon::parse($project->project_date)->format('M Y') : null,
            'category' => $project->category?->name,
        ])
        ->all());

    $skills = Cache::remember('portfolio.skills', 3600, fn () => Skill::orderByDesc('level')
        ->orderBy('name')
        ->get()
        ->map(fn (Skill $skill) => [
            'name' => $skill->name,
            'level' => $skill->level,
            'description' => $skill->description,
        ])
        ->all());

    $experiences = Cache::remember('portfolio.experiences', 3600, fn () => Experience::orderByDesc('start_year')
        ->get()
        ->map(fn (Experience $experience) => [
            'start_year' => $experience->start_year,
            'end_year' => $experience->end_year,
            'position' => $experience->position,
            'company' => $experience->company,
            'description' => $experience->description,
        ])
        ->all());

    $publishedCount = Project::published()->count();

    return view('home', compact('featured', 'skills', 'experiences', 'publishedCount'));
})->name('home');

Route::get('/about', function () {
    $skills = Cache::remember('portfolio.skills', 3600, fn () => Skill::orderByDesc('level')
        ->orderBy('name')
        ->get()
        ->map(fn (Skill $skill) => [
            'name' => $skill->name,
            'level' => $skill->level,
            'description' => $skill->description,
        ])
        ->all());

    $educations = Cache::remember('portfolio.educations', 3600, fn () => Education::orderByDesc('start_year')
        ->get()
        ->map(fn (Education $education) => [
            'start_year' => $education->start_year,
            'end_year' => $education->end_year,
            'degree' => $education->degree,
            'institution' => $education->institution,
            'gpa' => $education->gpa,
        ])
        ->all());

    $publishedCount = Project::published()->count();

    return view('about', compact('skills', 'educations', 'publishedCount'));
})->name('about');

Route::get('/skills', function () {
    $skills = Cache::remember('portfolio.skills', 3600, fn () => Skill::orderByDesc('level')
        ->orderBy('name')
        ->get()
        ->map(fn (Skill $skill) => [
            'name' => $skill->name,
            'level' => $skill->level,
            'description' => $skill->description,
        ])
        ->all());

    $technologies = Technology::withCount([
        'projects' => fn ($query) => $query->published(),
    ])->orderByDesc('projects_count')->orderBy('name')->get();

    return view('skills', compact('skills', 'technologies'));
})->name('skills');

Route::get('/resume', function () {
    $skills = Cache::remember('portfolio.skills', 3600, fn () => Skill::orderByDesc('level')
        ->orderBy('name')
        ->get()
        ->map(fn (Skill $skill) => [
            'name' => $skill->name,
            'level' => $skill->level,
            'description' => $skill->description,
        ])
        ->all());

    $experiences = Cache::remember('portfolio.experiences', 3600, fn () => Experience::orderByDesc('start_year')
        ->get()
        ->map(fn (Experience $experience) => [
            'start_year' => $experience->start_year,
            'end_year' => $experience->end_year,
            'position' => $experience->position,
            'company' => $experience->company,
            'description' => $experience->description,
        ])
        ->all());

    $educations = Cache::remember('portfolio.educations', 3600, fn () => Education::orderByDesc('start_year')
        ->get()
        ->map(fn (Education $education) => [
            'start_year' => $education->start_year,
            'end_year' => $education->end_year,
            'degree' => $education->degree,
            'institution' => $education->institution,
            'gpa' => $education->gpa,
        ])
        ->all());

    $projects = Project::published()->with('category')->latest()->take(6)->get();
    $technologies = Technology::orderBy('name')->get();

    return view('resume', compact('skills', 'experiences', 'educations', 'projects', 'technologies'));
})->name('resume');

Route::get('/experience', fn () => view('experience', [
    'experiences' => Cache::remember('portfolio.experiences', 3600, fn () => Experience::orderByDesc('start_year')
        ->get()
        ->map(fn (Experience $experience) => [
            'start_year' => $experience->start_year,
            'end_year' => $experience->end_year,
            'position' => $experience->position,
            'company' => $experience->company,
            'description' => $experience->description,
        ])
        ->all()),
]))->name('experience');

Route::get('/education', fn () => view('education', [
    'educations' => Cache::remember('portfolio.educations', 3600, fn () => Education::orderByDesc('start_year')
        ->get()
        ->map(fn (Education $education) => [
            'start_year' => $education->start_year,
            'end_year' => $education->end_year,
            'degree' => $education->degree,
            'institution' => $education->institution,
            'gpa' => $education->gpa,
        ])
        ->all()),
]))->name('education');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Route create dan mutasi proyek dilindungi auth + admin sebelum route slug {project:slug}
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::resource('projects', ProjectController::class)->except(['index', 'create', 'show']);
});

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.detail');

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
        Route::post('/cache/clear', [ProjectController::class, 'clearPortfolioCache'])->name('cache.clear');
        Route::get('contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');
        Route::resource('skills', SkillAdminController::class)->except(['show']);
        Route::resource('experiences', ExperienceAdminController::class)->except(['show']);
        Route::resource('categories', CategoryAdminController::class)->only(['index', 'store', 'update', 'destroy']);
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
