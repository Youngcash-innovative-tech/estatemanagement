<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;

Route::view('/', 'welcome')->name('home');

Route::post('/inquiry/store', [FrontendController::class, 'submitInquiryForm'])
    ->name('inquiry.store');

 Route::get('/', [FrontendController::class, 'home'])
    ->name('home');
 Route::get('/inquiry', [FrontendController::class, 'inquiry'])
    ->name('inquiry');
Route::post('/newsletter-subscribe', [FrontendController::class, 'newsletterSubscribe'])
    ->name('newsletter.subscribe');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
