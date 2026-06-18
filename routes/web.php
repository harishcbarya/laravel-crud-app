<?php

use App\Http\Controllers\CrudeController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
});

// Crude Functionality
Route::get('/', [CrudeController::class, 'index']);
Route::get('view',[CrudeController::class, 'view']);
Route::get('delete/{id}',[CrudeController::class,'delete']);


Route::get('edit/{id}',[CrudeController::class, 'edit']);
Route::post('update/{id}',[CrudeController::class, 'update'])->name('update');


Route::get('insert',[CrudeController::class, 'insert']);
Route::post('insertdata',[CrudeController::class, 'insertData'])->name('insertdata');
// Crude Functionality