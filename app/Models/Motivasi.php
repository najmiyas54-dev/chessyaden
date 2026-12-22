<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motivasi extends Model
{
    protected $table = 'motivasi';
    protected $fillable = ['from_user_id', 'to_user_id', 'body', 'reaction'];

    public function from() { return $this->belongsTo(User::class, 'from_user_id'); }
    public function to()   { return $this->belongsTo(User::class, 'to_user_id'); }
}
