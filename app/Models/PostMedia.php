<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostMedia extends Model
{
    protected $fillable = [
        'post_id',
        'path',
        'media_type',   // ← changed from 'type' to 'media_type'
        'order',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
