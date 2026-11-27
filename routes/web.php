<?php

use App\Http\Controllers\DepositTermsController;
use App\Http\Controllers\SessionController;
use App\Http\Middleware\EnsureCabinetRole;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');
Route::view('/index.html', 'index')->name('home.legacy');
Route::get('/private.html', [DepositTermsController::class, 'show'])->name('deposits.show');
Route::view('/business.html', 'business')->name('business');

Route::middleware('guest')->group(function () {
    Route::view('/auth-phone.html', 'auth-phone')->name('login.phone');
    Route::post('/auth-phone.html', [SessionController::class, 'start'])->name('login.start');
    Route::get('/auth-verify.html', [SessionController::class, 'showCode'])->name('login.verify');
    Route::post('/auth-verify.html', [SessionController::class, 'verify'])
        ->middleware('throttle:training-code')->name('login.confirm');
});

Route::middleware('auth')->group(function () {
    Route::get('/cabinet', [SessionController::class, 'cabinet'])->name('cabinet');
    Route::view('/account.html', 'account')->middleware(EnsureCabinetRole::class.':'.User::ROLE_CLIENT)->name('account');
    Route::view('/staff.html', 'account')->middleware(EnsureCabinetRole::class.':'.User::ROLE_EMPLOYEE)->name('staff.account');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});
