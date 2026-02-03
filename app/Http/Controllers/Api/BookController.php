<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * GET /api/books - Get all books
     */
    public function index()
    {
        try {
            $books = Book::all();
            
            return response()->json([
                'success' => true,
                'count' => $books->count(),
                'data' => $books
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving books'
            ], 500);
        }
    }

    /**
     * GET /api/books/{id} - Get single book (TASK 1)
     */
    public function show($id)
    {
        try {
            $book = Book::find($id);
            
            if (!$book) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book not found'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $book
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving book'
            ], 500);
        }
    }

    /**
     * POST /api/books - Create book
     */
    public function store(Request $request)
    {
        try {
            // Validate input
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'year' => 'required|integer|min:1000|max:' . date('Y')
            ]);
            
            // Create book
            $book = Book::create($validatedData);
            
            return response()->json([
                'success' => true,
                'message' => 'Book created successfully',
                'data' => $book
            ], 201); // 201 = Created
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422); // 422 = Unprocessable Entity
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating book: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /api/books/{id} - Update book (TASK 2)
     */
    public function update(Request $request, $id)
    {
        try {
            // Find book
            $book = Book::find($id);
            
            if (!$book) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book not found'
                ], 404);
            }
            
            // Validate input (all fields optional for update)
            $validatedData = $request->validate([
                'title' => 'sometimes|string|max:255',
                'author' => 'sometimes|string|max:255',
                'year' => 'sometimes|integer|min:1000|max:' . date('Y')
            ]);
            
            // Update book
            $book->update($validatedData);
            
            return response()->json([
                'success' => true,
                'message' => 'Book updated successfully',
                'data' => $book
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating book: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/books/{id} - Delete book (TASK 3)
     */
    public function destroy($id)
    {
        try {
            $book = Book::find($id);
            
            if (!$book) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book not found'
                ], 404);
            }
            
            $book->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Book deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting book'
            ], 500);
        }
    }
}