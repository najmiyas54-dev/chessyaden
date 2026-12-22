<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = ['icon', 'title', 'subtitle', 'order', 'profile_image', 'description', 'memories_description', 'full_name', 'nickname', 'mbti', 'birthday', 'zodiac', 'favorite_things', 'favorite_music', 'likes', 'dislikes', 'habits', 'random_facts'];

    public function images()
    {
        return $this->hasMany(CardImage::class);
    }
}
