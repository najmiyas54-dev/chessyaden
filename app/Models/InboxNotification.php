<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InboxNotification extends Model
{
    protected $fillable = ['user_id', 'type', 'preview', 'from_name', 'is_read'];

    public function user() { return $this->belongsTo(User::class); }
}
