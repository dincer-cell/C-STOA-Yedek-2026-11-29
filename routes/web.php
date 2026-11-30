<?php

use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);
Route::post('/teklif', [QuoteController::class, 'store'])->middleware('throttle:6,1')->name('quote.store');
Route::get('/rehber-ve-tur-hizmetleri/{tour:slug}', [SiteController::class, 'tour'])->name('tour');
Route::get('/{slug}', [SiteController::class, 'show'])->where('slug', '(?!kurulum$)[a-z0-9\-]+')->name('page');
