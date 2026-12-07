<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationHistory extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'topic_id',
        'topic_title',
        'course_title',
        'priority',
        'priority_label',
        'reason',
        'steps',
        'status',
        'completed_at',
        'fingerprint',
    ];

    protected function casts(): array
    {
        return [
            'steps' => 'array',
            'completed_at' => 'datetime',
            'priority' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}
