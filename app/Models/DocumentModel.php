<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentModel extends Model
{
    protected $table = 'documents';

    protected $fillable = [
        'book_id',
        'file_name',
        'file_path',
        'total_pages'
    ];

    // public function book()
    // {
    //     return $this->belongsTo(BookModel::class,'book_id');
    // }
}