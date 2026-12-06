<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\StaffApplicationController;
use App\Http\Controllers\StaffTermsController;
use App\Http\Middleware\EnsureCabinetRole;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('index'))->name('home');
Route::get('/index.html', fn () => view('index'))->name('home.legacy');
Route::get('/private.html', [OfferController::class, 'show'])->name('deposits.show');
Route::get('/business.html', [OfferController::class, 'show'])->defaults('segment', 'BUSINESS')->name('business');

Route::middleware('guest')->controller(SessionController::class)->group(function () {
    Route::get('/auth-phone.html', 'create')->name('login.phone');
    Route::post('/auth-phone.html', 'start')->name('login.start');
    Route::get('/auth-verify.html', 'showCode')->name('login.verify');
    Route::post('/auth-verify.html', 'verify')->middleware('throttle:training-code')->name('login.confirm');
});

Route::middleware('auth')->group(function () {
    Route::get('/cabinet', [SessionController::class, 'cabinet'])->name('cabinet');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::middleware(EnsureCabinetRole::class.':'.User::ROLE_CLIENT)
        ->controller(ApplicationController::class)->group(function () {
            Route::get('/account.html', 'index')->name('account');
            Route::get('/applications/confirm', 'confirm')->block()->name('applications.confirm');
            Route::post('/applications', 'store')->block()->name('applications.store');
            Route::get('/applications/{application}/receipt', 'receipt')
                ->whereNumber('application')->name('applications.receipt');
            Route::post('/applications/{application}/cancel', 'cancel')
                ->whereNumber('application')->name('applications.cancel');
            Route::get('/loan-applications/{application}/receipt', 'receipt')
                ->defaults('type', 'loan')->whereNumber('application')->name('loans.receipt');
            Route::post('/loan-applications/{application}/cancel', 'cancel')
                ->defaults('type', 'loan')->whereNumber('application')->name('loans.cancel');
        });

    Route::middleware(EnsureCabinetRole::class.':'.User::ROLE_EMPLOYEE)->group(function () {
        Route::get('/staff.html', [StaffApplicationController::class, 'index'])->name('staff.account');
        Route::get('/staff/{type}/applications/{application}', [StaffApplicationController::class, 'show'])
            ->whereNumber('application')->name('staff.applications.show');
        Route::post('/staff/{type}/applications/{application}', [StaffApplicationController::class, 'update'])
            ->whereNumber('application')->name('staff.applications.update');
        Route::get('/staff/terms', [StaffTermsController::class, 'index'])->name('staff.terms.index');
        Route::post('/staff/{type}/terms/{product}', [StaffTermsController::class, 'store'])
            ->whereNumber('product')->name('staff.terms.store');
    });
});
