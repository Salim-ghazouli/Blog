<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PostController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/password/email', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::post('/password/reset', [AuthController::class, 'reset'])->name('password.update');
Route::get('/create', [PostController::class, 'create_post'])->middleware('auth:sanctum');
Route::get('/view', [PostController::class, 'view_post']);
Route::get('/like', [PostController::class, 'toggleLike'])->middleware('auth:sanctum');
Route::post('/comment', [PostController::class, 'addCommment'])->middleware('auth:sanctum');
Route::get('/comments', [PostController::class, 'getCommentsByPostId']);