<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class CompletedLessonsRelationManager extends RelationManager
{
    protected static string $relationship = 'completedLessons';

    protected static ?string $title = 'Tamamlanan Dersler';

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
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('course.name')
                    ->label('Kurs')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('title')
                    ->label('Ders Başlığı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('duration')
                    ->label('Süre')
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
                
                TextColumn::make('pivot.completed_at')
                    ->label('Tamamlanma Tarihi')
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
            ->defaultSort('pivot.completed_at', 'desc');
    }
}
