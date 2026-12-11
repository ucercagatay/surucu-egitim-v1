<?php

namespace App\Filament\School\Concerns;

use App\Models\School;

trait BelongsToCurrentSchool
{
    protected static function currentSchool(): School
    {
        return auth()->user()->school;
    }

    protected static function currentSchoolId(): int
    {
        return (int) auth()->user()->school_id;
    }
}
