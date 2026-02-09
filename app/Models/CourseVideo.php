<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CourseVideo extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'duration',
        'video_url',
        'order',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Kullanıcının bu dersi tamamlayıp tamamlamadığını kontrol et
     */
    public function isCompletedByUser(int $userId): bool
    {
        return $this->completedByUsers()
            ->where('user_id', $userId)
            ->whereNotNull('completed_at')
            ->exists();
    }

    /**
     * Bu dersi tamamlayan kullanıcılar
     */
    public function completedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lesson_progress', 'course_video_id', 'user_id')
            ->withPivot('completed_at')
            ->withTimestamps();
    }
}
