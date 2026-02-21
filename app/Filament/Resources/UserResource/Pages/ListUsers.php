<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;
use Filament\Notifications\Notification;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('seedFrontendData')
                ->label('Frontend Verilerini Yükle')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Frontend Verilerini Yükle')
                ->modalDescription('Bu işlem frontend\'deki tüm mock dataları (kurslar, videolar, sorular) veritabanına yükleyecektir. Devam etmek istiyor musunuz?')
                ->modalSubmitActionLabel('Evet, Yükle')
                ->action(function () {
                    try {
                        Artisan::call('db:seed', [
                            '--class' => 'FrontendDataSeeder',
                            '--force' => true,
                        ]);

                        Notification::make()
                            ->title('Başarılı!')
                            ->body('Frontend verileri başarıyla yüklendi.')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Hata!')
                            ->body('Veriler yüklenirken bir hata oluştu: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
            Actions\CreateAction::make(),
        ];
    }
}
