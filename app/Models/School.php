<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A driving school (tenant). Every school uses the same domain; its manager
 * works in the /panel Filament panel and only sees the school's own students.
 */
class School extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'city',
        'address',
        'is_active',
        'license_expires_at',
        'student_limit',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'license_expires_at' => 'datetime',
            'student_limit' => 'integer',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function students(): HasMany
    {
        return $this->users()->where('role', User::ROLE_STUDENT);
    }

    public function managers(): HasMany
    {
        return $this->users()->where('role', User::ROLE_SCHOOL_ADMIN);
    }

    public function examSettings(): HasMany
    {
        return $this->hasMany(SchoolExamSetting::class);
    }

    /**
     * A suspended school (deactivated or licence ended) locks out its managers and students.
     */
    public function isSuspended(): bool
    {
        return ! $this->is_active
            || ($this->license_expires_at !== null && $this->license_expires_at->isPast());
    }

    public function hasReachedStudentLimit(): bool
    {
        return $this->student_limit !== null
            && $this->students()->count() >= $this->student_limit;
    }
}
