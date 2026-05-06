<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    protected $table = 'user_notifications';
    protected $fillable = ['user_id', 'type', 'data', 'is_read'];
    protected $casts = ['data' => 'array', 'is_read' => 'boolean'];
}
