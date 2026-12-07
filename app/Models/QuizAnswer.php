<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    protected $guarded = [];
    protected $casts = ['is_correct' => 'boolean'];

    public function attempt() { return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id'); }
    public function question() { return $this->belongsTo(Question::class); }
    public function choice() { return $this->belongsTo(Choice::class); }
}
