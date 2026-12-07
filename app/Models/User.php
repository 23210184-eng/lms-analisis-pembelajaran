<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'target_score',
    'notify_recommendations',
    'notify_deadlines',
    'notify_learning_reminders',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'target_score' => 'integer',
            'notify_recommendations' => 'boolean',
            'notify_deadlines' => 'boolean',
            'notify_learning_reminders' => 'boolean',
        ];
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }

    public function taughtCourses()
{
    return $this->hasMany(Course::class, 'lecturer_id');
}

public function isLecturer(): bool
{
    return $this->role === 'dosen';
}

    public function completedMaterials()
    {
        return $this->belongsToMany(Material::class, 'material_progress')
            ->withTimestamps();
    }

    public function recommendationHistories(): HasMany
    {
        return $this->hasMany(RecommendationHistory::class);
    }

    public function reminders()
{
    return $this->hasMany(Reminder::class);
}

}
