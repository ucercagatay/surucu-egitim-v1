<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamResource\Pages;
use App\Filament\Resources\ExamResource\RelationManagers;
use App\Models\Exam;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Sınav Yönetimi';

    protected static ?string $modelLabel = 'Sınav';

    protected static ?string $pluralModelLabel = 'Sınav';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Sınav Ayarları')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Sınav Başlığı')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                
                                Textarea::make('description')
                                    ->label('Açıklama')
                                    ->rows(4)
                                    ->helperText('Sınav giriş ekranında görünecek açıklama metni')
                                    ->columnSpanFull(),
                                
                                TextInput::make('time_limit')
                                    ->label('Süre Limiti')
                                    ->helperText('Dakika cinsinden')
                                    ->numeric()
                                    ->default(30)
                                    ->required()
                                    ->suffixIcon('heroicon-o-clock'),
                                
                                TextInput::make('question_limit')
                                    ->label('Soru Limiti')
                                    ->helperText('Havuzdan çekilecek rastgele soru sayısı (boş bırakılırsa tümü)')
                                    ->numeric()
                                    ->suffixIcon('heroicon-o-question-mark-circle'),
                                
                                TextInput::make('passing_score')
                                    ->label('Geçme Notu')
                                    ->helperText('Yüzde cinsinden (örn: 70)')
                                    ->numeric()
                                    ->default(70)
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->required()
                                    ->suffix('%')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditExam::route('/'),
        ];
    }
}
