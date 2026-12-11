<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = [
        'title',
        'description',
        'time_limit',
        'question_limit',
        'passing_score',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function schoolSettings(): HasMany
    {
        return $this->hasMany(SchoolExamSetting::class);
    }

    /**
     * Exams a student of the given school may take: every exam the school has not switched off.
     */
    public function scopeAvailableForSchool(Builder $query, ?int $schoolId): Builder
    {
        if ($schoolId === null) {
            return $query;
        }

        return $query->whereDoesntHave('schoolSettings', fn (Builder $q) => $q
            ->where('school_id', $schoolId)
            ->where('is_active', false));
    }

    /**
     * The exam's settings as the given school configured them; a null override keeps the exam's value.
     *
     * @return array{time_limit: int, question_limit: ?int, passing_score: int}
     */
    public function settingsForSchool(?int $schoolId): array
    {
        $override = match (true) {
            $schoolId === null => null,
            $this->relationLoaded('schoolSettings') => $this->schoolSettings->firstWhere('school_id', $schoolId),
            default => $this->schoolSettings()->where('school_id', $schoolId)->first(),
        };

        return [
            'time_limit' => (int) ($override?->time_limit ?? $this->time_limit),
            'question_limit' => $override?->question_limit ?? $this->question_limit,
            'passing_score' => (int) ($override?->passing_score ?? ($this->passing_score ?: 70)),
        ];
    }
}
