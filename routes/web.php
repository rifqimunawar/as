<?php

use App\Http\Controllers\GlobalController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//   return view('welcome');
// });
Route::get('/', function () {
  return redirect()->route('main.index');
});
Route::get('/global/get_menu', [GlobalController::class, 'getMenu']);
