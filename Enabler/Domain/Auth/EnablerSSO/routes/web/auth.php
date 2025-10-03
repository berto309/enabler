<?php
namespace Enabler\Domain\Auth\EnablerSSO\routes;

use Illuminate\Support\Facades\Route;

Route::domain('auth.'.config('app.domain'))->group(function (): void {
    Route::get('signin', \Enabler\Domain\Auth\EnablerSSO\Controllers\Login::class)->name('enabler-sso.signin');

    Route::post('process-signin', \Enabler\Domain\Auth\EnablerSSO\Controllers\ProcessLogin::class)->name('enabler-sso.process-signin');
    Route::get('process-logout', \Enabler\Domain\Auth\EnablerSSO\Controllers\ProcessLogout::class)->name('enabler-sso.logout');

    Route::get('forgot-my-password',  \Enabler\Domain\Auth\EnablerSSO\Controllers\Forgot::class)->name('enabler-sso.password.request');
    Route::post('forgot-my-password',  \Enabler\Domain\Auth\EnablerSSO\Controllers\ProcessForgot::class)->name('enabler-sso.password.email');
    Route::get('reset-my-password/{token}', \Enabler\Domain\Auth\EnablerSSO\Controllers\Reset::class)->name('enabler-sso.password.reset');
    Route::post('reset-my-password',  \Enabler\Domain\Auth\EnablerSSO\Controllers\ProcessReset::class)->name('enabler-sso.password.update');
});
