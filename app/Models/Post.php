<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['tag', 'title', 'description', 'content', 'meta', 'image', 'content_image', 'order'];

    public function images()
    {
        return $this->hasMany(PostImage::class);
    }
}
