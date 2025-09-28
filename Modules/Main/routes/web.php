<?php

use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\AuthController;
use Modules\Main\Http\Controllers\DepositController;
use Modules\Main\Http\Controllers\MainController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('mains', MainController::class)->names('main');
// });
Route::prefix('app')->group(function () {

  Route::get('/', [MainController::class, 'index'])->name('main.index');
  Route::get('/register', [AuthController::class, 'register'])->name('main.register');
  Route::post('/registerStore', [AuthController::class, 'registerStore'])->name('main.registerStore');
  Route::post('/loginStore', [AuthController::class, 'loginStore'])->name('main.loginStore');
  Route::get('/mainLogout', [AuthController::class, 'mainLogout'])->name('main.mainLogout');

  Route::get('/gameList', [MainController::class, 'gameList'])->name('main.gameList');
  Route::get('/promo', [MainController::class, 'promo'])->name('main.promo');
  Route::get('/deposit', [MainController::class, 'deposit'])->name('main.deposit')->middleware('auth');
  Route::post('/deposit/store', [DepositController::class, 'depositStore'])->name('main.depositStore')->middleware('auth');
  Route::get('/profile', [MainController::class, 'profile'])->name('main.profile')->middleware('auth');

  Route::get('/startGame', [MainController::class, 'startGame'])->name('main.startGame')->middleware('auth');
});
