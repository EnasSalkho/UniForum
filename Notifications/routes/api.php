<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/notifications', [NotificationController::class, 'store']);
Route::get('/notifications/{userId}', [NotificationController::class, 'index']);
Route::patch('/notifications/{id}', [NotificationController::class, 'markAsRead']);
