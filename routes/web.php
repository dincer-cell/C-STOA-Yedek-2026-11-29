<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->middleware(\App\Http\Middleware\SetLocale::class)->name('home');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);

// İngilizce sürüm: /en ve /en/{slug}
Route::prefix('en')->middleware(\App\Http\Middleware\SetLocale::class.':en')->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('en.home');
    Route::get('/{slug}', [SiteController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('en.page');
});

Route::get('/{slug}', [SiteController::class, 'show'])->where('slug', '(?!kurulum$|en$)[a-z0-9\-]+')->middleware(\App\Http\Middleware\SetLocale::class)->name('page');
