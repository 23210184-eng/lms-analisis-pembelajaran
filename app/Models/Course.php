<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = [];

    public function topics() { return $this->hasMany(Topic::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function lecturer() { return $this->belongsTo(User::class, 'lecturer_id'); }
    public function students() { return $this->belongsToMany(User::class, 'enrollments'); }
}
