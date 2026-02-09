<?php

namespace App\Filament\Resources\CourseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Grid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class VideosRelationManager extends RelationManager
{
    protected static string $relationship = 'videos';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Video Başlığı')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Textarea::make('description')
                            ->label('Açıklama')
                            ->rows(3)
                            ->columnSpanFull(),
                        
                        TextInput::make('video_url')
                            ->label('Video URL (YouTube)')
                            ->url()
                            ->required()
                            ->prefixIcon('heroicon-o-play-circle')
                            ->helperText('YouTube video linkini yapıştırın')
                            ->columnSpanFull(),
                        
                        TextInput::make('duration')
                            ->label('Süre')
                            ->placeholder('15:30')
                            ->helperText('Dakika:Saniye formatında')
                            ->maxLength(10),
                        
                        TextInput::make('order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('order')
                    ->label('Sıra')
                    ->sortable()
                    ->width(60),
                
                TextColumn::make('title')
                    ->label('Başlık')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('description')
                    ->label('Açıklama')
                    ->limit(40)
                    ->wrap(),
                
                TextColumn::make('duration')
                    ->label('Süre')
                    ->badge()
                    ->color('gray'),
                
                IconColumn::make('video_url')
                    ->label('Video')
                    ->icon('heroicon-o-play-circle')
                    ->color('danger'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }
}
