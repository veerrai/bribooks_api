<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chapter;
use App\Models\BookModel;

class ChapterController extends Controller
{

    // POST /api/books/{id}/chapters
    public function store(Request $request,$id)
    {

        $request->validate([
            'title'=>'required',
            'content'=>'nullable',
            'chapter_number'=>'required|integer'
        ]);

        $book=BookModel::findOrFail($id);

        $chapter=Chapter::create([

            'book_id'=>$book->id,
            'title'=>$request->title,
            'content'=>$request->content,
            'chapter_number'=>$request->chapter_number

        ]);

        return response()->json([

            'status'=>true,
            'message'=>'Chapter Created Successfully',
            'data'=>$chapter

        ],201);

    }

    // PUT /api/chapters/{id}

    public function update(Request $request,$id)
    {

        $chapter=Chapter::findOrFail($id);

        $chapter->update([

            'title'=>$request->title ?? $chapter->title,
            'content'=>$request->content ?? $chapter->content,
            'chapter_number'=>$request->chapter_number ?? $chapter->chapter_number

        ]);

        return response()->json([

            'status'=>true,
            'message'=>'Chapter Updated Successfully',
            'data'=>$chapter

        ]);

    }

    // DELETE /api/chapters/{id}

    public function destroy($id)
    {

        $chapter=Chapter::findOrFail($id);

        $chapter->delete();

        return response()->json([

            'status'=>true,
            'message'=>'Chapter Deleted Successfully'

        ]);

    }

    // GET /api/books/{id}/chapters

    public function index($id)
    {

        $book=BookModel::findOrFail($id);

        return response()->json([

            'status'=>true,
            'data'=>$book->chapters

        ]);

    }

}