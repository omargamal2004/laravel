<?php

use App\Http\Controllers\commentController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;


Route::get('/', [IndexController::class, 'index']);
Route::get('/About', [IndexController::class, 'About']);
Route::get('/Contact', [IndexController::class, 'Contact']);
Route::get('/job', [JobController::class, 'index']);
Route::get('/blog', [PostController::class, 'index']);
Route::get('/blog/create', [PostController::class, 'create']);
Route::get('/blog/delete', [PostController::class, 'delete']);
Route::get('/blog/{id}', [PostController::class, 'show']);

Route::get('/Comments', [CommentController::class, 'index']);
Route::get('/Comments/create', [CommentController::class, 'create']);

Route::get('/Tags', [TagController::class, 'index']);
Route::get('/Tags/create', [TagController::class, 'create']);
Route::get('/Tags/test-many', [TagController::class, 'testManyToMany']);
