<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

Route::any('/{path}', function (Request $request, $path) {

    $postService = "http://localhost:8001/api";
    $likeService = "http://localhost:8002/api";
    $notificationService = "http://localhost:8003/api";

    if (preg_match('/\blike\b/', $path)) {
        $url = "$likeService/$path";

    } elseif (preg_match('/\bnotifications\b/', $path)) {
        $url = "$notificationService/$path";

    } else {
        $url = "$postService/$path";
    }

    $response = Http::withHeaders([
        "Accept" => "application/json",
        "Content-Type" => "application/json",
    ])->send($request->method(), $url, [
        "query" => $request->query(),
        "json" => $request->all(),
    ]);

    return response($response->body(), $response->status())
        ->withHeaders($response->headers());

})->where('path','.*');
