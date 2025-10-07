<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;


Route::get('/', [IndexController::class, 'index']);
Route::get('/About', [IndexController::class, 'About']);
Route::get('/Contact', [IndexController::class, 'Contact']);
Route::get('/job', [JobController::class, 'index']);

