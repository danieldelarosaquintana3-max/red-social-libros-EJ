<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'title',
        'author',
        'description',
        'cover_url'
    ];

    public function comments() {
        return $this->hasMany(Comment::class);
    }

}
