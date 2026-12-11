<?php

namespace App\Filament\Resources\SchoolResource\Pages;

use App\Filament\Resources\SchoolResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSchool extends EditRecord
{
    protected static string $resource = SchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->modalDescription('Kurs silinirse yöneticileri ve öğrencileri kurssuz kalır (hesaplar silinmez). Geçici durdurmak için "Aktif" anahtarını kapatın.'),
        ];
    }
}
