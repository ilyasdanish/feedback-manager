<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifications extends Model
{
    use HasFactory;
    protected $fillable = [
        'type', 'title', 'content', 'timestamp', 'read', 'user', 'user_email'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'read' => 'boolean',
    ];

    public function actions()
    {
        return $this->hasMany(NotificationActions::class);
    }
}
