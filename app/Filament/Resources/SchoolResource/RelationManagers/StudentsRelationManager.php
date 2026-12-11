<?php

namespace App\Filament\Resources\SchoolResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Read-only overview; students are created by the school itself in /panel
 * (or from Kullanıcılar here).
 */
class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';

    protected static ?string $title = 'Öğrenciler';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Ad Soyad')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('email')->label('E-posta')->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('Telefon')->default('-'),
                Tables\Columns\TextColumn::make('membership_expires_at')
                    ->label('Üyelik Bitişi')
                    ->dateTime('d.m.Y')
                    ->placeholder('Süresiz')
                    ->color(fn ($state) => $state?->isPast() ? 'danger' : null),
            ])
            ->defaultSort('name');
    }
}
