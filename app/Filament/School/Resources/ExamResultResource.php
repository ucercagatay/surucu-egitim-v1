<?php

namespace App\Filament\School\Resources;

use App\Filament\School\Concerns\BelongsToCurrentSchool;
use App\Filament\School\Resources\ExamResultResource\Pages;
use App\Models\Exam;
use App\Models\ExamResult;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ExamResultResource extends Resource
{
    use BelongsToCurrentSchool;

    protected static ?string $model = ExamResult::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $modelLabel = 'Sınav Sonucu';

    protected static ?string $pluralModelLabel = 'Sınav Sonuçları';

    protected static ?string $navigationLabel = 'Sınav Sonuçları';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'sinav-sonuclari';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'exam'])
            ->whereHas('user', fn (Builder $query) => $query->where('school_id', static::currentSchoolId()));
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Öğrenci')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('exam.title')
                    ->label('Sınav')
                    ->searchable(),
                Tables\Columns\TextColumn::make('score')
                    ->label('Puan')
                    ->formatStateUsing(fn ($state) => '%' . $state)
                    ->badge()
                    ->color(fn ($state) => $state >= 70 ? 'success' : ($state >= 50 ? 'warning' : 'danger'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Durum')
                    ->formatStateUsing(fn (string $state): string => $state === 'passed' ? 'Geçti' : 'Kaldı')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'passed' ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('total_questions')
                    ->label('Doğru / Soru')
                    ->formatStateUsing(fn ($state, ExamResult $record) => $state ? "{$record->correct_count}/{$state}" : '-'),
                Tables\Columns\TextColumn::make('time_spent_seconds')
                    ->label('Süre')
                    ->formatStateUsing(fn ($state) => $state ? sprintf('%d:%02d', intdiv($state, 60), $state % 60) : '-')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('completed_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Durum')
                    ->options(['passed' => 'Geçenler', 'failed' => 'Kalanlar'])
                    ->native(false),
                Tables\Filters\SelectFilter::make('exam_id')
                    ->label('Sınav')
                    ->options(fn () => Exam::pluck('title', 'id'))
                    ->native(false),
            ])
            ->defaultSort('completed_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExamResults::route('/'),
        ];
    }
}
