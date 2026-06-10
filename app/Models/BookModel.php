<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class BookModel extends Model
{
    protected $table = 'books';
    protected $fillable = [
        'user_id',
        'title',
        'author',
        'pages',
        'chapters',
        'published_date',
        'is_published'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
