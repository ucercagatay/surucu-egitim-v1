<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsGroupResource\Pages;
use App\Filament\Resources\SmsGroupResource\RelationManagers;
use App\Models\SmsGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextColumn\TextColumnSize;

class SmsGroupResource extends Resource
{
    protected static ?string $model = SmsGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function getModelLabel(): string
    {
        return 'SMS Rehber Grubu';
    }

    public static function getPluralModelLabel(): string
    {
        return 'SMS Rehber Grupları';
    }

    public static function getNavigationLabel(): string
    {
        return 'SMS Rehber';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Grup Bilgileri')
                    ->schema([
                        TextInput::make('title')
                            ->label('Grup Adı')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Örn: Salı Grubu, Personel, VIP Müşteriler')
                            ->columnSpanFull(),
                    ]),
                
                Section::make('Grup Üyeleri')
                    ->description('Bu gruba dahil edilecek kişilerin ad ve telefon bilgilerini ekleyin.')
                    ->schema([
                        Repeater::make('members')
                            ->relationship('members')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Ad Soyad')
                                    ->maxLength(255)
                                    ->placeholder('Örn: Ahmet Yılmaz')
                                    ->columnSpan(1),
                                
                                TextInput::make('phone')
                                    ->label('Telefon Numarası')
                                    ->required()
                                    ->tel()
                                    ->placeholder('05551234567')
                                    ->maxLength(20)
                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel('Kişi Ekle')
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? $state['phone'] ?? 'Yeni Kişi')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Grup Adı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('members_count')
                    ->label('Üye Sayısı')
                    ->counts('members')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Oluşturulma Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListSmsGroups::route('/'),
            'create' => Pages\CreateSmsGroup::route('/create'),
            'edit' => Pages\EditSmsGroup::route('/{record}/edit'),
        ];
    }
}
