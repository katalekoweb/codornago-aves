<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicSiteController;

Route::controller(PublicSiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/por-que-criar-aves', 'whyPoultry')->name('why-poultry');
    Route::get('/cuidar-e-aumentar-rendimento', 'careAndYield')->name('care-and-yield');
    Route::get('/como-comecar', 'howToStart')->name('how-to-start');
    Route::get('/sobre', 'about')->name('about');
    Route::get('/contactos', 'contact')->name('contact');
    Route::post('/contactos', 'sendContact')->name('contact.send');
    Route::get('/termos-de-uso', 'terms')->name('terms');
    Route::get('/politica-de-privacidade', 'privacy')->name('privacy');
});

Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');

