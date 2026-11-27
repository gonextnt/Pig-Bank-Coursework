<?php

use App\Http\Controllers\DepositTermsController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');
Route::view('/index.html', 'index')->name('home.legacy');
Route::get('/private.html', [DepositTermsController::class, 'show'])->name('deposits.show');
Route::view('/business.html', 'business')->name('business');
Route::view('/account.html', 'account')->name('account');
Route::view('/auth-phone.html', 'auth-phone')->name('login.phone');
Route::view('/auth-verify.html', 'auth-verify')->name('login.verify');
