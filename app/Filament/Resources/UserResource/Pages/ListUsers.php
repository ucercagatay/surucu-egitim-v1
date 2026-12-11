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
            Actions\ActionGroup::make([
                Actions\Action::make('runMigrations')
                    ->label('Migration Çalıştır')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Migration Çalıştır')
                    ->modalDescription('Tüm bekleyen migration\'lar çalıştırılacaktır. Bu işlem veritabanı yapısını güncelleyecektir. Devam etmek istiyor musunuz?')
                    ->modalSubmitActionLabel('Evet, Çalıştır')
                    ->action(function () {
                        try {
                            Artisan::call('migrate', ['--force' => true]);
                            $output = Artisan::output();

                            Notification::make()
                                ->title('Başarılı!')
                                ->body('Migration\'lar başarıyla çalıştırıldı.')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Hata!')
                                ->body('Migration çalıştırılırken hata oluştu: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                
                Actions\Action::make('seedFrontendData')
                    ->label('Frontend Verilerini Yükle')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Frontend Verilerini Yükle')
                    ->modalDescription('Bu işlem frontend\'deki tüm mock dataları (kurslar, videolar, sorular) veritabanına yükleyecektir. Devam etmek istiyor musunuz?')
                    ->modalSubmitActionLabel('Evet, Yükle')
                    // Demo seeder resets passwords to "password"; never allow it in production.
                    ->hidden(fn (): bool => app()->isProduction())
                    ->action(function () {
                        abort_if(app()->isProduction(), 403);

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
            ])
                ->label('Veritabanı İşlemleri')
                ->icon('heroicon-o-cog-6-tooth')
                ->button(),
            Actions\CreateAction::make(),
        ];
    }
}
