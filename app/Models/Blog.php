<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = ['author_id', 'title', 'slug', 'thumbnail', 'summary', 'content', 'tags', 'status'];

    public function author()
    {
        return $this->belongsTo(User::class , 'author_id');
    }
}
