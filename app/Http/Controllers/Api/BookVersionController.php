<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookModel;
use App\Models\BookVersionModel;

class BookVersionController extends Controller
{
    // Create New Version
    public function store($id)
    {
        $book = BookModel::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book Not Found'
            ], 404);
        }

        $version = BookVersionModel::create([

            'book_id' => $book->id,

            'version_number' => BookVersionModel::where('book_id', $book->id)->count() + 1,

            'snapshot' => [

                'title' => $book->title,
                'author' => $book->author,
                'published_date' => $book->published_date,
                'is_published' => $book->is_published,

                'chapters' => [],

                'pages' => []

            ]

        ]);

        return response()->json([
            'status' => true,
            'message' => 'Book Version Created Successfully',
            'data' => $version
        ], 201);
    }

    // Get All Versions
    public function index($id)
    {
        $book = BookModel::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book Not Found'
            ], 404);
        }

        $versions = BookVersionModel::where('book_id', $id)
            ->orderBy('version_number', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $versions
        ]);
    }

    // Get Single Version
    public function show($id, $versionId)
    {
        $version = BookVersionModel::where('book_id', $id)
            ->where('id', $versionId)
            ->first();

        if (!$version) {
            return response()->json([
                'status' => false,
                'message' => 'Version Not Found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $version
        ]);
    }
}