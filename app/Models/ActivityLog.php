<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'action',
        'course_id',
        'topic_id',
        'material_id',
        'duration_seconds',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Simpan aktivitas pengguna yang sedang login.
     */
    public static function record(string $action, array $data = []): self
    {
        $userId = Auth::id();

        if (! $userId) {
            throw new \RuntimeException(
                'Aktivitas tidak dapat dicatat karena pengguna belum login.'
            );
        }

        return static::create([
            'user_id' => $userId,
            'action' => $action,
            'course_id' => $data['course_id'] ?? null,
            'topic_id' => $data['topic_id'] ?? null,
            'material_id' => $data['material_id'] ?? null,
            'duration_seconds' => $data['duration_seconds'] ?? 0,
        ]);
    }
}