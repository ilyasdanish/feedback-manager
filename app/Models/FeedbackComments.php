<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackComments extends Model
{
    use HasFactory;

    protected $table = 'feedback_comments';

    protected $fillable = ['user_id', 'feedback_id', 'parent_id', 'body'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(FeedbackComments::class, 'parent_id');
    }

    public function media()
    {
        return $this->hasMany(FeedbackCommentsMedia::class, 'comment_id');
    }
}
