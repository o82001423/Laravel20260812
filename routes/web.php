<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PhoneController;

Route::resource('/cars', CarController::class);
Route::resource('/cats', CatController::class);
Route::resource('/student', StudentController::class);
Route::resource('/phone', PhoneController::class);



Route::get('/', function() {

return redirect()->route('student.index');
});

// Route::get('/', function() {

// return redirect()->route('phone.index');
// });