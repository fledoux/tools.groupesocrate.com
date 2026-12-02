<?php

use App\Http\Controllers\GmailSignatureController;
use App\Http\Controllers\GoogleLoginController;
use Illuminate\Support\Facades\Route;

Route::view('/connexion', 'google-login')->name('login');
Route::get('/auth/google', [GoogleLoginController::class, 'redirect'])->middleware('throttle:20,1')->name('google.redirect');
Route::get('/auth/google/callback', [GoogleLoginController::class, 'callback'])->middleware('throttle:20,1')->name('google.callback');

Route::middleware('auth')->group(function (): void {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::redirect('/tableau-de-bord', '/');
    Route::post('/deconnexion', [GoogleLoginController::class, 'logout'])->name('logout');
    Route::get('/signatures-gmail', [GmailSignatureController::class, 'index'])->name('gmail-signatures');
    Route::post('/signatures-gmail/profile', [GmailSignatureController::class, 'saveProfile'])->name('gmail-signatures.profile');
    Route::post('/signatures-gmail/preview', [GmailSignatureController::class, 'preview'])->name('gmail-signatures.preview');
    Route::post('/signatures-gmail/deploy', [GmailSignatureController::class, 'deploy'])
        ->middleware('throttle:10,1')
        ->name('gmail-signatures.deploy');
});
