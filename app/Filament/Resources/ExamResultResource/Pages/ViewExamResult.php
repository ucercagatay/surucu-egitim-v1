<?php

namespace App\Filament\Resources\ExamResultResource\Pages;

use App\Filament\Resources\ExamResultResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewExamResult extends ViewRecord
{
    protected static string $resource = ExamResultResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Öğrenci Bilgileri')
                    ->schema([
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Öğrenci Adı'),
                        Infolists\Components\TextEntry::make('user.email')
                            ->label('E-posta'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Sınav Bilgileri')
                    ->schema([
                        Infolists\Components\TextEntry::make('exam.title')
                            ->label('Sınav Adı'),
                        Infolists\Components\TextEntry::make('completed_at')
                            ->label('Sınav Tarihi')
                            ->dateTime('d.m.Y H:i'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Sonuç Detayları')
                    ->schema([
                        Infolists\Components\TextEntry::make('score')
                            ->label('Puan')
                            ->formatStateUsing(fn ($state) => $state . '%')
                            ->badge()
                            ->color(fn ($state) => match (true) {
                                $state < 50 => 'danger',
                                $state >= 50 && $state < 70 => 'warning',
                                $state >= 70 => 'success',
                                default => 'gray',
                            }),
                        
                        Infolists\Components\TextEntry::make('status')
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
                            }),
                        
                        Infolists\Components\TextEntry::make('correct_count')
                            ->label('Doğru Cevap')
                            ->badge()
                            ->color('success'),
                        
                        Infolists\Components\TextEntry::make('incorrect_count')
                            ->label('Yanlış Cevap')
                            ->badge()
                            ->color('danger'),
                        
                        Infolists\Components\TextEntry::make('total_questions')
                            ->label('Toplam Soru')
                            ->formatStateUsing(fn ($state, $record) => $state ? "{$record->correct_count}/{$state}" : '-'),
                        
                        Infolists\Components\TextEntry::make('time_spent_seconds')
                            ->label('Süre')
                            ->formatStateUsing(function ($state) {
                                if (!$state) return '-';
                                $minutes = floor($state / 60);
                                $seconds = $state % 60;
                                return sprintf('%d:%02d', $minutes, $seconds);
                            }),
                    ])
                    ->columns(3),
            ]);
    }
}
