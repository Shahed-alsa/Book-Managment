<?php

use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class);

Route::post('/books/{id}/categories/attach', [BookCategoryController::class, 'attach']);
Route::delete('/books/{id}/categories/detach', [BookCategoryController::class, 'detach']);
Route::put('/books/{id}/categories/sync', [BookCategoryController::class, 'sync']);
Route::post('/books/{id}/categories/sync-without-detaching', [BookCategoryController::class, 'syncWithoutDetaching']);
Route::patch('/books/{id}/categories/toggle', [BookCategoryController::class, 'toggle']);