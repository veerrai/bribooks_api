<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookVersionModel extends Model
{

 protected $table = 'book_versions';
    protected $fillable = [
        'book_id',
        'version_number',
        'snapshot'
    ];

    protected $casts = [
        'snapshot' => 'array'
    ];

    public function book()
    {
        return $this->belongsTo(BookModel::class,'book_id');
    }

    public function versions()
{
    return $this->hasMany(BookVersionModel::class,'book_id');
}
}