<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaraController;


//Route::get('/', function () {
//    return view('welcome');
//});

//Route::get('/test', function() {
//    $items = \App\Models\LaraModel::all();
//    dd($items);
//});

Route::get('/test', function() {
    return "Р1";
});

Route::get('/', [LaraController::class, 'index']);
//Route::get('/products', [LaraController::class, 'show'])->name('show');
