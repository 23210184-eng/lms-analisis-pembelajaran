<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $guarded = [];

    public function topic() { return $this->belongsTo(Topic::class); }
    public function answers() { return $this->hasMany(QuizAnswer::class); }
}
