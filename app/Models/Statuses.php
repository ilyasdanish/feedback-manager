<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statuses extends Model
{
    use HasFactory;
    protected $table = 'statuses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'status',
        'mark_closed',
        'order',
        'type',
        'color'
    ];

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'status_id', 'id');
    }

}
