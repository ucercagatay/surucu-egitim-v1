<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    public static function getModelLabel(): string
    {
        return 'Kurs';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Kurslar';
    }

    public static function getNavigationLabel(): string
    {
        return 'Kurslar';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)
                    ->schema([
                        // Sol Taraf - Geniş (2 sütun)
                        Section::make('Kurs Bilgileri')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Kurs Adı')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                
                                Textarea::make('description')
                                    ->label('Açıklama')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                
                                TextInput::make('icon')
                                    ->label('İkon (Emoji)')
                                    ->helperText('Örn: 🚦, 🚗, 🏥')
                                    ->maxLength(10),
                                
                                TextInput::make('order')
                                    ->label('Sıralama')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Düşük sayı önce gösterilir'),
                            ])
                            ->columnSpan(2),

                        // Sağ Taraf - Dar (1 sütun)
                        Section::make('Medya ve Ayarlar')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Kurs Görseli')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->directory('courses')
                                    ->visibility('public')
                                    ->columnSpanFull(),

                                Toggle::make('is_active')
                                    ->label('Yayında')
                                    ->helperText('Kurs aktif mi?')
                                    ->default(true)
                                    ->columnSpanFull(),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Görsel')
                    ->circular()
                    ->size(50)
                    ->defaultImageUrl(fn ($record) => $record->icon ? null : null),
                
                TextColumn::make('icon')
                    ->label('İkon')
                    ->formatStateUsing(fn ($state) => $state ?: '📚')
                    ->size('lg')
                    ->toggleable(),
                
                TextColumn::make('name')
                    ->label('Kurs Adı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('description')
                    ->label('Açıklama')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->description)
                    ->wrap(),
                
                TextColumn::make('videos_count')
                    ->label('Video Sayısı')
                    ->counts('videos')
                    ->badge()
                    ->color('primary'),
                
                ToggleColumn::make('is_active')
                    ->label('Durum')
                    ->sortable(),
                
                TextColumn::make('order')
                    ->label('Sıra')
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('created_at')
                    ->label('Oluşturulma')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Durum')
                    ->placeholder('Tümü')
                    ->trueLabel('Aktif')
                    ->falseLabel('Pasif'),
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

    public static function getRelations(): array
    {
        return [
            RelationManagers\VideosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
