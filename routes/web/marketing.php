<?php

use App\Http\Controllers\SearchWorkspacesController;
use Enabler\Domain\Auth\EnablerSSO\Mail\PasswordReset;
use Illuminate\Support\Facades\Route;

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


Route::get('/', function () {
    return view('welcome');
});


// Route::get('/mail', function () {
//     return new  PasswordReset(email: 'rob@gmail.com', token: uniqid(), customerID: 1);
// });

// Route::namespace('Enabler\Domain\Marketing\SearchWorkspaces\Controllers')->group(function(){
// Route::get('search', SearchWorkspacesController::class)->name('search.index');
// });
