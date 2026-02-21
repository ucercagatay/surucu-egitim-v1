<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ExamHistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'examResults';

    protected static ?string $title = 'Sınav Geçmişi';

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
            ->recordTitleAttribute('exam.title')
            ->columns([
                TextColumn::make('exam.title')
                    ->label('Sınav Adı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('score')
                    ->label('Puan')
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state < 50 => 'danger',
                        $state >= 50 && $state < 70 => 'warning',
                        $state >= 70 => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                
                TextColumn::make('status')
                    ->label('Durum')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'passed' => 'Geçti',
                        'failed' => 'Kaldı',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'passed' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                
                TextColumn::make('correct_count')
                    ->label('Doğru')
                    ->badge()
                    ->color('success'),
                
                TextColumn::make('incorrect_count')
                    ->label('Yanlış')
                    ->badge()
                    ->color('danger'),
                
                TextColumn::make('total_questions')
                    ->label('Toplam')
                    ->formatStateUsing(fn ($state, $record) => $state ? "{$record->correct_count}/{$state}" : '-')
                    ->badge()
                    ->color('info')
                    ->toggleable(),
                
                TextColumn::make('time_spent_seconds')
                    ->label('Süre')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        $minutes = floor($state / 60);
                        $seconds = $state % 60;
                        return sprintf('%d:%02d', $minutes, $seconds);
                    })
                    ->toggleable(),
                
                TextColumn::make('completed_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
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
            ->defaultSort('completed_at', 'desc');
    }
}
