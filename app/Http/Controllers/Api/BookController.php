<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookModel;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{


    // Create Book
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'pages' => 'required|integer',
            'chapters' => 'required|integer',
            'published_date' => 'nullable|date',
            'is_published' => 'boolean'
        ]);

        $book = BookModel::create([
            'user_id' => 1,
            'title' => $validated['title'],
            'author' => $validated['author'],
            'pages' => $validated['pages'],
            'chapters' => $validated['chapters'],
            'published_date' => $validated['published_date'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Book Created Successfully',
            'data' => $book
        ], 201);
    }

    // Get All Books
    public function index()
    {
        $books = BookModel::where('user_id', Auth::id())->latest()->get();

        return response()->json([
            'status' => true,
            'data' => $books
        ]);
    }

    // Get Single Book
    public function show($id)
    {
        $book = BookModel::where('user_id', Auth::id())->find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book Not Found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $book
        ]);
    }

    // Update Book
    public function update(Request $request, $id)
    {
        $book = BookModel::where('user_id', Auth::id())->find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book Not Found'
            ], 404);
        }

        if ($book->is_published) {
            return response()->json([
                'status' => false,
                'message' => 'Published books are read only'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'pages' => 'sometimes|integer',
            'chapters' => 'sometimes|integer',
            'published_date' => 'nullable|date',
            'is_published' => 'boolean'
        ]);

        $book->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Book Updated Successfully',
            'data' => $book
        ]);
    }

    // Delete Book
    public function destroy($id)
    {
        $book = BookModel::where('user_id', Auth::id())->find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book Not Found'
            ], 404);
        }

        if ($book->is_published) {
            return response()->json([
                'status' => false,
                'message' => 'Published books cannot be deleted'
            ], 403);
        }

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Book Deleted Successfully'
        ]);
    }
}
