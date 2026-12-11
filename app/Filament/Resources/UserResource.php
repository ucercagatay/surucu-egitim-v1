<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getModelLabel(): string
    {
        return 'Kullanıcı';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Kullanıcılar';
    }

    public static function getNavigationLabel(): string
    {
        return 'Kullanıcılar';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Temel Bilgiler')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Ad Soyad')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('E-posta')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Select::make('role')
                            ->label('Rol')
                            ->options(User::ROLE_LABELS)
                            ->required()
                            ->default(User::ROLE_STUDENT)
                            ->native(false)
                            ->live(),
                        Forms\Components\Select::make('school_id')
                            ->label('Sürücü Kursu')
                            ->relationship('school', 'name')
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->helperText('Öğrenci için boş bırakılırsa doğrudan platforma bağlı olur.')
                            ->visible(fn (Forms\Get $get): bool => $get('role') !== User::ROLE_ADMIN)
                            ->required(fn (Forms\Get $get): bool => $get('role') === User::ROLE_SCHOOL_ADMIN)
                            ->dehydrateStateUsing(fn ($state, Forms\Get $get) => $get('role') === User::ROLE_ADMIN ? null : $state),
                        Forms\Components\TextInput::make('password')
                            ->label('Şifre')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('İletişim ve İzinler')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Telefon')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('05XX XXX XX XX'),
                        Forms\Components\Toggle::make('is_sms_approved')
                            ->label('SMS Onayı')
                            ->helperText('Kullanıcı SMS gönderimine izin veriyor mu?')
                            ->default(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Üyelik Bilgileri')
                    ->schema([
                        Forms\Components\DateTimePicker::make('membership_expires_at')
                            ->label('Üyelik Bitiş Tarihi')
                            ->helperText('Kullanıcının üyeliğinin ne zaman sona ereceğini belirtin')
                            ->native(false)
                            ->displayFormat('d.m.Y H:i')
                            ->timezone('Europe/Istanbul')
                            ->default(now()->addMonths(3)), // Varsayılan 3 ay
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Ad Soyad')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-posta')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telefon')
                    ->searchable()
                    ->default('-'),
                Tables\Columns\TextColumn::make('role')
                    ->label('Rol')
                    ->formatStateUsing(fn (string $state): string => User::ROLE_LABELS[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        User::ROLE_ADMIN => 'danger',
                        User::ROLE_SCHOOL_ADMIN => 'warning',
                        User::ROLE_STUDENT => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('school.name')
                    ->label('Sürücü Kursu')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),
                Tables\Columns\IconColumn::make('is_sms_approved')
                    ->label('SMS Onayı')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('membership_expires_at')
                    ->label('Üyelik Bitişi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->badge()
                    ->formatStateUsing(function ($state, $record) {
                        if (!$state) return 'Belirtilmemiş';
                        $daysLeft = (int) now()->diffInDays($state, false);
                        if ($daysLeft < 0) return 'Süresi Dolmuş';
                        if ($daysLeft == 0) return 'Bugün Bitiyor';
                        return $daysLeft . ' gün kaldı';
                    })
                    ->color(function ($record) {
                        if (!$record->membership_expires_at) return 'gray';
                        $daysLeft = now()->diffInDays($record->membership_expires_at, false);
                        if ($daysLeft < 0) return 'danger'; // Süresi dolmuş
                        if ($daysLeft <= 30) return 'warning'; // 30 gün içinde bitiyor
                        return 'success';
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Oluşturulma')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Rol')
                    ->options(User::ROLE_LABELS)
                    ->native(false),
                Tables\Filters\SelectFilter::make('school_id')
                    ->label('Sürücü Kursu')
                    ->relationship('school', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_sms_approved')
                    ->label('SMS Onayı')
                    ->placeholder('Tümü')
                    ->trueLabel('Onaylı')
                    ->falseLabel('Onaysız'),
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
            RelationManagers\CompletedLessonsRelationManager::class,
            RelationManagers\ExamHistoryRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
