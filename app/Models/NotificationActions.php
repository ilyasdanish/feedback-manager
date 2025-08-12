<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationActions extends Model
{
    use HasFactory;
    protected $fillable = [
        'label', 'action_type', 'target',
    ];

    public function notification()
    {
        return $this->belongsTo(Notifications::class);
    }
}
