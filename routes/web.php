<?php

use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/admin/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        Route::prefix('posts/{type}')->name('posts.')->group(function () {
            Route::get('/', [PostController::class, 'index'])->whereIn('type', ['news', 'announcement'])->name('index');
            Route::get('/create', [PostController::class, 'create'])->whereIn('type', ['news', 'announcement'])->name('create');
            Route::post('/', [PostController::class, 'store'])->whereIn('type', ['news', 'announcement'])->name('store');
            Route::get('/{post}/edit', [PostController::class, 'edit'])->whereIn('type', ['news', 'announcement'])->name('edit');
            Route::put('/{post}', [PostController::class, 'update'])->whereIn('type', ['news', 'announcement'])->name('update');
            Route::delete('/{post}', [PostController::class, 'destroy'])->whereIn('type', ['news', 'announcement'])->name('destroy');
        });

        Route::resource('users', UserController::class)->except('show');

        Route::middleware('role:admin')->group(function () {
            Route::resource('hero-slides', HeroSlideController::class)->except('show');
            Route::resource('pages', PageController::class)->except('show');
            Route::resource('study-programs', StudyProgramController::class)->except('show');
            Route::resource('facilities', FacilityController::class)->except('show');
            Route::resource('testimonials', TestimonialController::class)->except('show');
            Route::resource('site-links', SiteLinkController::class)->except('show');
        });
    });

Route::controller(PublicPageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'programs')->name('programs');
    Route::get('/fasilitas', 'facilities')->name('facilities');
    Route::get('/berita', 'newsIndex')->name('news.index');
    Route::get('/berita/{slug}', 'newsShow')->name('news.show');
});
