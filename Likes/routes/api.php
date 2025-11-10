<?php

use App\Http\Controllers\LikeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('like',[LikeController::class,'store']);
Route::delete('like/{id}',[LikeController::class,'destroy']);
Route::get('like/post/{post_id}',[LikeController::class,'countLikes']);
