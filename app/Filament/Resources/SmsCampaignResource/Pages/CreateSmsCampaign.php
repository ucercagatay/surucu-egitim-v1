<?php

namespace App\Filament\Resources\SmsCampaignResource\Pages;

use App\Filament\Resources\SmsCampaignResource;
use App\Jobs\SendSmsCampaignJob;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateSmsCampaign extends CreateRecord
{
    protected static string $resource = SmsCampaignResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Kampanya oluşturulurken status pending olarak başlat
        $data['status'] = 'pending';
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // Kampanya oluşturulduktan sonra Job'ı dispatch et
        SendSmsCampaignJob::dispatch($this->record);

        Notification::make()
            ->title('SMS Kampanyası Oluşturuldu')
            ->body('Kampanya kuyruğa eklendi ve gönderim başlatıldı.')
            ->success()
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
