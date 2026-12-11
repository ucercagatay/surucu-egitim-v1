<?php

namespace App\Filament\School\Resources\StudentResource\Pages;

use App\Filament\School\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Yeni Öğrenci'),
        ];
    }

    public function getSubheading(): ?string
    {
        $school = auth()->user()->school;
        $count = $school->students()->count();

        return $school->student_limit
            ? "{$count} / {$school->student_limit} öğrenci"
            : "{$count} öğrenci";
    }
}
