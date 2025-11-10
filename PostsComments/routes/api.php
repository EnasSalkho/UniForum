<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('/users', UserController::class);


Route::apiResource('/posts', PostController::class);


Route::get('/posts/{post_id}/comments', [CommentController::class, 'index']);
Route::apiResource('/comments', CommentController::class);
