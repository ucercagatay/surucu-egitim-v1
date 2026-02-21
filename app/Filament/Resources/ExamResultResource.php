<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamResultResource\Pages;
use App\Filament\Resources\ExamResultResource\RelationManagers;
use App\Models\ExamResult;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;

class ExamResultResource extends Resource
{
    protected static ?string $model = ExamResult::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    public static function getModelLabel(): string
    {
        return 'Sınav Sonucu';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Sınav Sonuçları';
    }

    public static function getNavigationLabel(): string
    {
        return 'Sınav Sonuçları';
    }

    public static function form(Form $form): Form
    {
        // Salt okunur - form gerekmez
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Öğrenci Adı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('exam.title')
                    ->label('Sınav Adı')
                    ->searchable()
                    ->sortable(),
                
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
                    ->color('success')
                    ->toggleable(),
                
                TextColumn::make('incorrect_count')
                    ->label('Yanlış')
                    ->badge()
                    ->color('danger')
                    ->toggleable(),
                
                TextColumn::make('total_questions')
                    ->label('Toplam Soru')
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
                SelectFilter::make('status')
                    ->label('Durum')
                    ->options([
                        'passed' => 'Geçenler',
                        'failed' => 'Kalanlar',
                    ])
                    ->native(false),
                
                Filter::make('completed_at')
                    ->form([
                        Forms\Components\DatePicker::make('completed_from')
                            ->label('Başlangıç Tarihi'),
                        Forms\Components\DatePicker::make('completed_until')
                            ->label('Bitiş Tarihi'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['completed_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('completed_at', '>=', $date),
                            )
                            ->when(
                                $data['completed_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('completed_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                ViewAction::make(),
            ])
            ->bulkActions([
                // Salt okunur - bulk actions yok
            ])
            ->defaultSort('completed_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExamResults::route('/'),
            'view' => Pages\ViewExamResult::route('/{record}'),
        ];
    }
}
