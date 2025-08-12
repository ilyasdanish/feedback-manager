<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackFormData extends Model
{
    use HasFactory;

    protected $table = 'feedback_form_data';

    protected $fillable = ['user_id', 'feedback_id', 'label_name', 'label', 'value'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
