<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'type',
        'body',
        'image_path',
        'video_url',
        'marks',
        'order',
        'correct_answer'
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function usesOptions(): bool
    {
        return in_array($this->type, ['binary', 'single', 'multiple']);
    }
}
