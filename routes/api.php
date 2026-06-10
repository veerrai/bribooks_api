<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BookVersionController;
use App\Http\Controllers\Api\ChapterController;
use App\Http\Controllers\Api\DocumentController;



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);


    Route::post('/books', [BookController::class, 'store']);
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);


    Route::post('/books/{id}/versions', [BookVersionController::class, 'store']);

    Route::get('/books/{id}/versions', [BookVersionController::class, 'index']);

    Route::get('/books/{id}/versions/{versionId}', [BookVersionController::class, 'show']);
});



Route::post('/books/{id}/chapters',[ChapterController::class,'store']);

Route::put('/chapters/{id}',[ChapterController::class,'update']);

Route::delete('/chapters/{id}',[ChapterController::class,'destroy']);

Route::get('/books/{id}/chapters',[ChapterController::class,'index']);


Route::post('/books/{id}/upload',[DocumentController::class,'upload']);