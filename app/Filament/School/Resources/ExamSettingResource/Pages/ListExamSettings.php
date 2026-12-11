<?php

namespace App\Filament\School\Resources\ExamSettingResource\Pages;

use App\Filament\School\Resources\ExamSettingResource;
use Filament\Resources\Pages\ListRecords;

class ListExamSettings extends ListRecords
{
    protected static string $resource = ExamSettingResource::class;

    public function getSubheading(): ?string
    {
        return 'Sorular merkezden yönetilir. Buradan hangi sınavların öğrencilerinize açık olacağını ve süre, soru sayısı, geçme notunu belirleyebilirsiniz.';
    }
}
