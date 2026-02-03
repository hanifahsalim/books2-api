<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Books2; // <- Correct model name

class BookController2 extends Controller
{
    // List all books
    public function index()
    {
        $books = Books2::all(); // <- Correct model reference
        return response()->json($books);
    }

    // Add a new book with validation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year'   => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        $book = Books2::create($validated); // <- Correct model reference

        return response()->json([
            'message' => 'Book added successfully',
            'book'    => $book
        ]);
    }

    // Retrieve a single book
    public function show($id)
    {
        $book = Books2::find($id); // <- Correct model reference

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json($book);
    }

    // Update a book
    public function update(Request $request, $id)
    {
        $book = Books2::find($id); // <- Correct model reference

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year'   => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        $book->update($validated);

        return response()->json([
            'message' => 'Book updated successfully',
            'book'    => $book
        ]);
    }

    // Delete a book
    public function destroy($id)
    {
        $book = Books2::find($id); // <- Correct model reference

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $book->delete();

        return response()->json(['message' => 'Book deleted successfully']);
    }
}
