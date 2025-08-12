<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackCommentsMedia extends Model
{
    use HasFactory;
    protected $fillable = ['comment_id', 'file_path'];

    public function comment()
    {
        return $this->belongsTo(FeedbackComments::class);
    }
}
