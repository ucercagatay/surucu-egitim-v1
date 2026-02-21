<?php

namespace App\Filament\Resources\ExamResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Soru Bilgileri')
                    ->schema([
                        RichEditor::make('question_text')
                            ->label('Soru Metni')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                            ])
                            ->columnSpanFull(),
                        
                        FileUpload::make('image_path')
                            ->label('Soru Görseli')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->directory('questions')
                            ->visibility('public')
                            ->imagePreviewHeight('200')
                            ->columnSpanFull(),
                        
                        Select::make('topic')
                            ->label('Konu Başlığı')
                            ->options([
                                'Trafik Kuralları' => 'Trafik Kuralları',
                                'Motor' => 'Motor',
                                'İlk Yardım' => 'İlk Yardım',
                                'Güvenli Sürüş' => 'Güvenli Sürüş',
                                'Ceza ve Para Cezaları' => 'Ceza ve Para Cezaları',
                                'Araç Bilgisi' => 'Araç Bilgisi',
                            ])
                            ->searchable()
                            ->native(false)
                            ->helperText('Soru hangi konuya ait?'),
                        
                        TextInput::make('order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0)
                            ->helperText('Düşük sayı önce gösterilir'),
                    ]),

                Section::make('Şıklar')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Textarea::make('option_a')
                                    ->label('A) Şıkkı Metni')
                                    ->required()
                                    ->rows(3),
                                
                                FileUpload::make('option_a_image')
                                    ->label('A) Şıkkı Görseli')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('questions/options')
                                    ->visibility('public')
                                    ->imagePreviewHeight('150'),
                                
                                Textarea::make('option_b')
                                    ->label('B) Şıkkı Metni')
                                    ->required()
                                    ->rows(3),
                                
                                FileUpload::make('option_b_image')
                                    ->label('B) Şıkkı Görseli')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('questions/options')
                                    ->visibility('public')
                                    ->imagePreviewHeight('150'),
                                
                                Textarea::make('option_c')
                                    ->label('C) Şıkkı Metni')
                                    ->required()
                                    ->rows(3),
                                
                                FileUpload::make('option_c_image')
                                    ->label('C) Şıkkı Görseli')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('questions/options')
                                    ->visibility('public')
                                    ->imagePreviewHeight('150'),
                                
                                Textarea::make('option_d')
                                    ->label('D) Şıkkı Metni')
                                    ->required()
                                    ->rows(3),
                                
                                FileUpload::make('option_d_image')
                                    ->label('D) Şıkkı Görseli')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('questions/options')
                                    ->visibility('public')
                                    ->imagePreviewHeight('150'),
                            ]),
                    ]),

                Section::make('Doğru Cevap')
                    ->schema([
                        Select::make('correct_answer')
                            ->label('Doğru Cevap')
                            ->options([
                                'a' => 'A) Şıkkı',
                                'b' => 'B) Şıkkı',
                                'c' => 'C) Şıkkı',
                                'd' => 'D) Şıkkı',
                            ])
                            ->required()
                            ->native(false)
                            ->helperText('Lütfen doğru cevabı seçin')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question_text')
            ->columns([
                TextColumn::make('order')
                    ->label('Sıra')
                    ->sortable()
                    ->width(60),
                
                ImageColumn::make('image_path')
                    ->label('Görsel')
                    ->size(50)
                    ->toggleable(),
                
                TextColumn::make('question_text')
                    ->label('Soru')
                    ->limit(60)
                    ->tooltip(fn ($record) => strip_tags($record->question_text))
                    ->html()
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),
                
                TextColumn::make('topic')
                    ->label('Konu')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('correct_answer')
                    ->label('Doğru Cevap')
                    ->formatStateUsing(fn ($state) => strtoupper($state))
                    ->badge()
                    ->color('success')
                    ->sortable(),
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
