<?php

use Enabler\Domain\Marketing\Controllers\RegisterCustomerController;
use Illuminate\Support\Facades\Route;
use Enabler\Domain\Marketing\Controllers\SearchWorkspacesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('register', [RegisterCustomerController::class, 'index'])->name('customer.register');


Route::domain(config('app.domain'))->group(function (): void {
Route::get('search', [SearchWorkspacesController::class, 'index'])->name('search.index');
});
