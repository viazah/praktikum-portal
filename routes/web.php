<?php

use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicPageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'programs')->name('programs');
    Route::get('/fasilitas', 'facilities')->name('facilities');
    Route::get('/berita', 'newsIndex')->name('news.index');
    Route::get('/berita/{slug}', 'newsShow')->name('news.show');
});
