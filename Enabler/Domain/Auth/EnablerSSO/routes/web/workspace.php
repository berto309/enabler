<?php

use Enabler\Domain\Workspace\Controllers\WorkspaceDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware(['workspace.status'])->group(function () {
      // Login redirects to global signin page for workspaces
    Route::get('login', fn (Request $request) => redirect()->route(route: 'enabler-sso.signin', parameters: ['to' => $request->get(key: 'sub')]));

    Route::middleware(['auth'])->group(function () {
        Route::get('dashboard', [WorkspaceDashboardController::class, 'index'])->name('workspace.dashboard');
    });
});

