<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SmsCampaignResource\Pages;
use App\Filament\Resources\SmsCampaignResource\RelationManagers;
use App\Models\SmsCampaign;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;

class SmsCampaignResource extends Resource
{
    protected static ?string $model = SmsCampaign::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    public static function getModelLabel(): string
    {
        return 'SMS Kampanyası';
    }

    public static function getPluralModelLabel(): string
    {
        return 'SMS Kampanyaları';
    }

    public static function getNavigationLabel(): string
    {
        return 'SMS Kampanyaları';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Kampanya Bilgileri')
                    ->schema([
                        TextInput::make('title')
                            ->label('Kampanya Başlığı')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Select::make('target_audience')
                            ->label('Hedef Kitle')
                            ->options([
                                'all_students' => 'Tüm Öğrenciler',
                                'active_students' => 'Güncel Öğrenciler (Aktif Üyelik)',
                                'expired_students' => 'Eski Öğrenciler (Süresi Dolmuş)',
                                'all_admins' => 'Tüm Adminler',
                                'custom_list' => 'Özel Liste',
                                'custom_group' => 'Özel Rehber Grubu',
                            ])
                            ->required()
                            ->default('all_students')
                            ->native(false)
                            ->live()
                            ->helperText('SMS gönderilecek kitleyi seçin'),
                        
                        Select::make('school_id')
                            ->label('Sürücü Kursu')
                            ->relationship('school', 'name')
                            ->placeholder('Tüm kurslar')
                            ->visible(fn ($get) => in_array($get('target_audience'), ['all_students', 'active_students', 'expired_students'], true))
                            ->native(false)
                            ->helperText('Boş bırakılırsa tüm kursların öğrencilerine gider')
                            ->searchable()
                            ->preload(),

                        Select::make('sms_group_id')
                            ->label('Rehber Grubu')
                            ->relationship('group', 'title')
                            ->required(fn ($get) => $get('target_audience') === 'custom_group')
                            ->visible(fn ($get) => $get('target_audience') === 'custom_group')
                            ->native(false)
                            ->helperText('SMS gönderilecek rehber grubunu seçin')
                            ->searchable()
                            ->preload(),
                        
                        Textarea::make('message')
                            ->label('Mesaj')
                            ->required()
                            ->rows(6)
                            ->maxLength(1600)
                            ->helperText(fn ($get) => 'Karakter: ' . strlen($get('message') ?? '') . ' / 1600')
                            ->live()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Başlık')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                TextColumn::make('target_audience')
                    ->label('Hedef Kitle')
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'all_students' => 'Tüm Öğrenciler',
                        'active_students' => 'Güncel Öğrenciler',
                        'expired_students' => 'Eski Öğrenciler',
                        'all_admins' => 'Tüm Adminler',
                        'custom_list' => 'Özel Liste',
                        'custom_group' => 'Özel Rehber Grubu',
                        default => $state ?? '-',
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'all_students' => 'success',
                        'active_students' => 'success',
                        'expired_students' => 'warning',
                        'all_admins' => 'info',
                        'custom_list' => 'warning',
                        'custom_group' => 'primary',
                        default => 'gray',
                    }),
                
                TextColumn::make('group.title')
                    ->label('Rehber Grubu')
                    ->visible(fn ($record) => $record && $record->target_audience === 'custom_group')
                    ->badge()
                    ->color('info'),
                
                TextColumn::make('status')
                    ->label('Durum')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Bekliyor',
                        'processing' => 'İşleniyor',
                        'completed' => 'Tamamlandı',
                        'failed' => 'Başarısız',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'completed' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                
                TextColumn::make('total_count')
                    ->label('Toplam')
                    ->badge()
                    ->color('primary'),
                
                TextColumn::make('success_count')
                    ->label('Başarılı')
                    ->badge()
                    ->color('success'),
                
                TextColumn::make('failed_count')
                    ->label('Başarısız')
                    ->badge()
                    ->color('danger'),
                
                TextColumn::make('success_rate')
                    ->label('Başarı Oranı')
                    ->formatStateUsing(fn ($record) => $record ? $record->success_rate . '%' : '0%')
                    ->badge()
                    ->color(fn ($record) => $record ? match (true) {
                        $record->success_rate >= 90 => 'success',
                        $record->success_rate >= 70 => 'warning',
                        default => 'danger',
                    } : 'gray')
                    ->sortable(query: function ($query, string $direction): \Illuminate\Database\Eloquent\Builder {
                        return $query->orderByRaw("(success_count * 100.0 / NULLIF(total_count, 0)) {$direction}");
                    }),
                
                TextColumn::make('sent_at')
                    ->label('Gönderim Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Durum')
                    ->options([
                        'pending' => 'Bekliyor',
                        'processing' => 'İşleniyor',
                        'completed' => 'Tamamlandı',
                        'failed' => 'Başarısız',
                    ])
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SmsLogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSmsCampaigns::route('/'),
            'create' => Pages\CreateSmsCampaign::route('/create'),
            'view' => Pages\ViewSmsCampaign::route('/{record}'),
        ];
    }
}
