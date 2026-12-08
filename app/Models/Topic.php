<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    protected $guarded = [];

    public function course() { return $this->belongsTo(Course::class); }
    public function materials() { return $this->hasMany(Material::class); }
    public function questions() { return $this->hasMany(Question::class); }
    public function quizAttempts() { return $this->hasMany(QuizAttempt::class); }
}
