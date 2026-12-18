<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatkulController;
use App\Http\Controllers\TugasController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('matkul', MatkulController::class);
Route::resource('tugas', TugasController::class)
    ->parameters(['tugas' => 'tugas']);

