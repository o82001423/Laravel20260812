<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\PhoneController;

Route::resource('/cars', CarController::class);
Route::resource('/cats', CatController::class);
Route::resource('/students', StudentsController::class);
// ✅ 建議將網址修改為全小寫的複數（符合 RESTful 規格）
Route::resource('/phone', PhoneController::class);



Route::get('/', function() {

return redirect()->route('students.index');
});

Route::get('/', function() {

return redirect()->route('phone.index');
});