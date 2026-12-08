<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $guarded = [];

    public function topic() { return $this->belongsTo(Topic::class); }
    public function choices() { return $this->hasMany(Choice::class); }
    public function quizAnswers() { return $this->hasMany(QuizAnswer::class); }
}
