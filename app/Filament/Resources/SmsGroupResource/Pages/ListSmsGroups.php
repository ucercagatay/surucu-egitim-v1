<?php

namespace App\Filament\Resources\SmsGroupResource\Pages;

use App\Filament\Resources\SmsGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSmsGroups extends ListRecords
{
    protected static string $resource = SmsGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
