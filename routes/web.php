<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CatController;

Route::resource('/cars', CarController::class);
Route::resource('/cats', CatController::class);

Route::get('/', function() {

return redirect()->route('cats.index');
});