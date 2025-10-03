<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::group(function (): void {
    // auth.enabler.test/login Login redirects to global signin page

    Route::get('login', fn (Request $request) => redirect()->route(route: 'enabler-sso.signin', parameters: ['to' => $request->get(key: 'sub')]));


// });


Route::domain(config('app.domain'))->group(function (): void {

});
