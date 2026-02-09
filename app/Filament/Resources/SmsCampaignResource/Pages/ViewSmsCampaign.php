<?php

namespace App\Filament\Resources\SmsCampaignResource\Pages;

use App\Filament\Resources\SmsCampaignResource;
use App\Jobs\RetryFailedSmsJob;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;

class ViewSmsCampaign extends ViewRecord
{
    protected static string $resource = SmsCampaignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('retryFailed')
                ->label('Hatalıları Tekrar Dene')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->visible(fn () => $this->record->failed_count > 0)
                ->requiresConfirmation()
                ->modalHeading('Hatalı Gönderimleri Tekrar Dene')
                ->modalDescription(fn () => "Bu kampanyadaki {$this->record->failed_count} adet hatalı gönderim tekrar denenecek. Onaylıyor musunuz?")
                ->modalSubmitActionLabel('Evet, Tekrar Dene')
                ->modalCancelActionLabel('İptal')
                ->action(function () {
                    RetryFailedSmsJob::dispatch($this->record);

                    Notification::make()
                        ->title('Tekrar Gönderim Başlatıldı')
                        ->body("{$this->record->failed_count} adet hatalı gönderim kuyruğa eklendi. İşlem arka planda devam edecek.")
                        ->success()
                        ->send();
                }),
        ];
    }
}
