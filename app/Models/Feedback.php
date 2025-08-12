<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'location',
        'images',
        'category_id',
        'template_id',
        'status_id',
        'receiver_id',
        'type',
        'user_id',
        'last_user_id',
        'form_data',
        'completed_date',
        'conducted_date'
    ];

    protected $cast=['receiver_id'=>'array'];



    public function categories()
    {
        return $this->hasMany(Categories::class, 'id', 'category_id');
    }

    public function receivers()
    {
        return $this->hasMany(User::class, 'id', 'receiver_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function lastUserEdit()
    {
        return $this->hasOne(User::class, 'id', 'last_user_id');
    }



    public function comments()
    {
        return $this->hasMany(FeedbackComments::class, 'feedback_id');
    }
    public function status()
    {
        return $this->belongsTo(Statuses::class, 'status_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id', 'id');
    }

    public function template()
    {
        return $this->belongsTo(Templates::class, 'template_id', 'id');
    }

    public function feedback_form_data()
    {
       // return $this->belongsTo(FeedbackFormData::class, 'feedback_id', 'id');
        return $this->hasMany(FeedbackFormData::class, 'feedback_id');
    }
}
