<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\CategoryController;

Route::get('/', [PortfolioController::class, 'home'])
    ->name('home');

Route::prefix('post')->name('post.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/profile-saya', function () {
        return view('post.profile-saya');
    })->name('profile-saya');

    Route::get('/admin-test', function () {
        return 'Selamat datang, Admin!';
    })->name('admin-test');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    Route::post('/dashboard/cache/clear', [DashboardController::class, 'clearCache'])
        ->name('dashboard.cache.clear');

    Route::resource('projects', ProjectController::class);

    Route::post(
        'projects/{project}/gallery',
        [ProjectGalleryController::class, 'store']
    )->name('projects.gallery.store');

    Route::delete(
        'projects/{project}/gallery/{image}',
        [ProjectGalleryController::class, 'destroy']
    )->name('projects.gallery.destroy');

    Route::put('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'update'])
        ->name('projects.gallery.update');

    Route::resource('contacts', ContactAdminController::class)
        ->only(['index', 'show']);

    Route::resource('skills', SkillController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('categories', CategoryController::class)
        ->except(['show']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/projects', [PortfolioController::class, 'projects'])
    ->name('projects');

Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])
    ->name('projects.show');

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

require __DIR__ . '/auth.php';
