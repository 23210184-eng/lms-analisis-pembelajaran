<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $guarded = [];
    protected $casts = ['due_date' => 'datetime'];

    public function course() { return $this->belongsTo(Course::class); }
}
