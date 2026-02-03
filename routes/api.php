<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController2;

// Optional test route — you can remove it after confirming API works
Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working',
    ]);
});

// Books2 CRUD routes
Route::get('/books2', [BookController2::class, 'index']);       // List all books
Route::post('/books2', [BookController2::class, 'store']);      // Add a new book
Route::get('/books2/{id}', [BookController2::class, 'show']);   // Retrieve a single book
Route::put('/books2/{id}', [BookController2::class, 'update']); // Update a book
Route::delete('/books2/{id}', [BookController2::class, 'destroy']); // Delete a book
