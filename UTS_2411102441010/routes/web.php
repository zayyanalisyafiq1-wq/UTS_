<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/dashboard', [AdminController::class, 'index'])
    ->middleware('role:admin');


Route::get('/', function () {
    return view('welcome');
});
