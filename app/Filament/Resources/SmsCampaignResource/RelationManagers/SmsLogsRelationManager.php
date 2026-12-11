<?php

namespace App\Filament\Resources\SmsCampaignResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class SmsLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'logs';

    protected static ?string $title = 'Gönderim Raporu';

    public function form(Form $form): Form
    {
        // Salt okunur - form gerekmez
        return $form
            ->schema([
                //
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('phone_number')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Kullanıcı')
                    ->searchable()
                    ->default('-')
                    ->sortable(),
                
                TextColumn::make('phone_number')
                    ->label('Telefon Numarası')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('status')
                    ->label('Durum')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'success' => 'Başarılı',
                        'failed' => 'Başarısız',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                
                TextColumn::make('error_message')
                    ->label('Hata Mesajı')
                    ->limit(100)
                    ->tooltip(fn ($record) => $record->error_message)
                    ->wrap()
                    // Escape the API response first; only the line breaks are rendered as HTML.
                    ->formatStateUsing(fn (?string $state): string => nl2br(e($state ?? '')))
                    ->html()
                    ->toggleable(),
                
                TextColumn::make('created_at')
                    ->label('Gönderim Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Durum')
                    ->options([
                        'success' => 'Başarılı',
                        'failed' => 'Başarısız',
                    ])
                    ->native(false),
            ])
            ->headerActions([
                // Salt okunur - create action yok
            ])
            ->actions([
                // Salt okunur - edit/delete yok
            ])
            ->bulkActions([
                // Salt okunur - bulk actions yok
            ])
            ->defaultSort('created_at', 'desc');
    }
}
