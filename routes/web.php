<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\StaffApplicationController;
use App\Http\Controllers\StaffTermsController;
use App\Http\Middleware\EnsureCabinetRole;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/private', [OfferController::class, 'show'])->name('deposits.show');
Route::get('/business', [OfferController::class, 'show'])->defaults('segment', 'BUSINESS')->name('business');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login.phone');
    Route::post('/login', [SessionController::class, 'start'])->name('login.start');
    Route::get('/login/verify', [SessionController::class, 'showCode'])->name('login.verify');
    Route::post('/login/verify', [SessionController::class, 'verify'])
        ->middleware('throttle:training-code')->name('login.confirm');
});

Route::middleware('auth')->group(function () {
    Route::get('/cabinet', [SessionController::class, 'cabinet'])->name('cabinet');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::middleware(EnsureCabinetRole::class.':'.User::ROLE_CLIENT)->group(function () {
        Route::get('/account', [ApplicationController::class, 'index'])->name('account');
        Route::get('/applications/confirm', [ApplicationController::class, 'confirm'])
            ->block()->name('applications.confirm');
        Route::post('/applications', [ApplicationController::class, 'store'])->block()->name('applications.store');
        Route::get('/applications/{application}/receipt', [ApplicationController::class, 'receipt'])
            ->whereNumber('application')->name('applications.receipt');
        Route::post('/applications/{application}/cancel', [ApplicationController::class, 'cancel'])
            ->whereNumber('application')->name('applications.cancel');
        Route::get('/loan-applications/{application}/receipt', [ApplicationController::class, 'receipt'])
            ->defaults('type', 'loan')->whereNumber('application')->name('loans.receipt');
        Route::post('/loan-applications/{application}/cancel', [ApplicationController::class, 'cancel'])
            ->defaults('type', 'loan')->whereNumber('application')->name('loans.cancel');
    });

    Route::middleware(EnsureCabinetRole::class.':'.User::ROLE_EMPLOYEE)->group(function () {
        Route::get('/staff', [StaffApplicationController::class, 'index'])->name('staff.account');
        Route::get('/staff/{type}/applications/{application}', [StaffApplicationController::class, 'show'])
            ->whereNumber('application')->name('staff.applications.show');
        Route::post('/staff/{type}/applications/{application}', [StaffApplicationController::class, 'update'])
            ->whereNumber('application')->name('staff.applications.update');
        Route::get('/staff/terms', [StaffTermsController::class, 'index'])->name('staff.terms.index');
        Route::post('/staff/{type}/terms/{product}', [StaffTermsController::class, 'store'])
            ->whereNumber('product')->name('staff.terms.store');
    });
});
