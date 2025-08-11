<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PostController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\LikeController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::get('posts', [PostController::class, 'index']);
Route::get('posts/{post}', [PostController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('posts', PostController::class)->except(['index', 'show']);
    Route::get('top-liked', [PostController::class, 'topLiked']);

    Route::post('posts/{post}/comments', [CommentController::class, 'store']);
    Route::apiResource('posts.comments', CommentController::class)->only(['index', 'update', 'destroy', 'show']);

    Route::post('posts/{post}/like', [LikeController::class, 'toggle']);
});
