<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookModel;
use App\Models\DocumentModel;

class DocumentController extends Controller
{
    public function upload(Request $request, $id)
    {
        // Debug //
        if (!$request->hasFile('document')) {
            return response()->json([
                'status' => false,
                'message' => 'File not received',
                'all' => $request->all(),
                'files' => $_FILES,
                'content_type' => $request->header('Content-Type'),
            ], 422);
        }

        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $book = BookModel::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Book Not Found'
            ], 404);
        }

        $file = $request->file('document');

        $filename = time() . '_' . $file->getClientOriginalName();

        $path = $file->storeAs('documents', $filename, 'public');

        $document = DocumentModel::create([
            'book_id' => $book->id,
            'file_name' => $filename,
            'file_path' => $path,
            'total_pages' => 1,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Document Uploaded Successfully',
            'data' => $document
        ], 201);
    }
}