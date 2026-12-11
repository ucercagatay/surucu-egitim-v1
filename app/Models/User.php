<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_SCHOOL_ADMIN = 'school_admin';
    public const ROLE_STUDENT = 'student';

    public const ROLE_LABELS = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_SCHOOL_ADMIN => 'Kurs Yöneticisi',
        self::ROLE_STUDENT => 'Öğrenci',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_sms_approved',
        'role',
        'school_id',
        'membership_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_sms_approved' => 'boolean',
            'membership_expires_at' => 'datetime',
        ];
    }

    /**
     * Check if user can access Filament admin panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => $this->role === self::ROLE_ADMIN,
            'school' => $this->role === self::ROLE_SCHOOL_ADMIN
                && $this->school !== null
                && ! $this->school->isSuspended(),
            default => false,
        };
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function isSchoolAdmin(): bool
    {
        return $this->role === self::ROLE_SCHOOL_ADMIN;
    }

    /**
     * Why this user may not use the site right now, or null when access is fine.
     * Admins are never blocked; students without a school are the platform's own students.
     */
    public function accessBlockReason(): ?string
    {
        if ($this->role === self::ROLE_ADMIN) {
            return null;
        }

        if ($this->school?->isSuspended()) {
            return 'Bağlı olduğunuz sürücü kursunun erişimi askıya alınmıştır. Lütfen kursunuzla iletişime geçin.';
        }

        if ($this->hasExpiredMembership()) {
            return 'Üyeliğinizin süresi dolmuştur. Lütfen kurs yönetimiyle iletişime geçin.';
        }

        return null;
    }

    /**
     * Students lose access once their membership end date has passed.
     * Admins are never blocked; a null end date means no expiry.
     */
    public function hasExpiredMembership(): bool
    {
        return $this->role === self::ROLE_STUDENT
            && $this->membership_expires_at !== null
            && $this->membership_expires_at->isPast();
    }

    /**
     * Tamamlanan dersler (lesson_progress üzerinden)
     */
    public function completedLessons(): BelongsToMany
    {
        return $this->belongsToMany(CourseVideo::class, 'lesson_progress', 'user_id', 'course_video_id')
            ->withPivot('completed_at')
            ->withTimestamps();
    }

    /**
     * Sınav sonuçları
     */
    public function examResults(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }

    /**
     * Görüntülenen reklamlar
     */
    public function advertisementViews(): HasMany
    {
        return $this->hasMany(\App\Models\AdvertisementView::class);
    }
}
