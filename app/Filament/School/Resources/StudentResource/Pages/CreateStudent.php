<?php

namespace App\Filament\School\Resources\StudentResource\Pages;

use App\Filament\School\Resources\StudentResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;

    protected function beforeCreate(): void
    {
        $school = auth()->user()->school;

        if ($school->hasReachedStudentLimit()) {
            Notification::make()
                ->title('Öğrenci limitine ulaşıldı')
                ->body("Kursunuz için en fazla {$school->student_limit} öğrenci açılabilir. Limit artışı için bizimle iletişime geçin.")
                ->danger()
                ->persistent()
                ->send();

            $this->halt();
        }
    }

    /**
     * The school and role are never taken from the form: a manager can only create students of their own school.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['role'] = User::ROLE_STUDENT;
        $data['school_id'] = auth()->user()->school_id;

        return $data;
    }
}
