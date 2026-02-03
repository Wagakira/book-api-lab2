<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

/*
|--------------------------------------------------------------------------
| BBT 3101 - Lab Assignment 2: Book Management API
|--------------------------------------------------------------------------
| Group: [Your Group Members]
| Date: [Submission Date]
|--------------------------------------------------------------------------
*/

// ========================
// HEALTH CHECK ENDPOINT
// ========================
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Book Management API - BBT 3101 Lab Assignment 2',
        'version' => '1.0.0',
        'timestamp' => now()->toISOString(),
        'group_members' => [
            'Student 1: [Admission Number 1]',
            'Student 2: [Admission Number 2]'
        ],
        'tasks_completed' => [
            'Task 1: GET /api/books/{id} - Retrieve single book',
            'Task 2: PUT /api/books/{id} - Update book',
            'Task 3: DELETE /api/books/{id} - Delete book',
            'Task 4: Postman testing with screenshots'
        ],
        'available_endpoints' => [
            'GET    /api/books' => 'Retrieve all books',
            'GET    /api/books/{id}' => 'Retrieve single book (TASK 1)',
            'POST   /api/books' => 'Create new book',
            'PUT    /api/books/{id}' => 'Update existing book (TASK 2)',
            'DELETE /api/books/{id}' => 'Delete a book (TASK 3)'
        ]
    ]);
});

// ========================
// BOOK CRUD OPERATIONS
// ========================

// OPTION 1: Using apiResource (Single line for all CRUD)
Route::apiResource('books', BookController::class);

// OPTION 2: Explicit routes (if you prefer clarity)
/*
Route::prefix('books')->group(function () {
    // Retrieve all books
    Route::get('/', [BookController::class, 'index']);
    
    // TASK 1: Retrieve single book
    Route::get('/{id}', [BookController::class, 'show']);
    
    // Create new book
    Route::post('/', [BookController::class, 'store']);
    
    // TASK 2: Update existing book
    Route::put('/{id}', [BookController::class, 'update']);
    
    // TASK 3: Delete a book
    Route::delete('/{id}', [BookController::class, 'destroy']);
});
*/

// ========================
// EXTRA: CUSTOM ENDPOINTS (Optional)
// ========================
Route::prefix('books')->group(function () {
    // Search books
    Route::get('/search/{keyword}', [BookController::class, 'search']);
    
    // Filter by year
    Route::get('/published/{year}', [BookController::class, 'filterByYear']);
});

// ========================
// FALLBACK FOR UNDEFINED ROUTES
// ========================
Route::fallback(function () {
    return response()->json([
        'status' => 'error',
        'message' => 'Endpoint not found. Use /api/test for available endpoints.',
        'code' => 404
    ], 404);
});