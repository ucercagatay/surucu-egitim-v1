<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolResource\Pages;
use App\Filament\Resources\SchoolResource\RelationManagers;
use App\Models\School;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SchoolResource extends Resource
{
    protected static ?string $model = School::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $modelLabel = 'Sürücü Kursu';

    protected static ?string $pluralModelLabel = 'Sürücü Kursları';

    protected static ?string $navigationLabel = 'Sürücü Kursları';

    protected static ?int $navigationSort = -1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Kurs Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Kurs Adı')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('phone')
                            ->label('Telefon')
                            ->tel()
                            ->maxLength(20),
                        Forms\Components\TextInput::make('email')
                            ->label('E-posta')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('city')
                            ->label('Şehir')
                            ->maxLength(100),
                        Forms\Components\Textarea::make('address')
                            ->label('Adres')
                            ->rows(2),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Hesap ve Lisans')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->helperText('Pasif kursun yöneticileri ve öğrencileri sisteme giremez.')
                            ->default(true),
                        Forms\Components\DateTimePicker::make('license_expires_at')
                            ->label('Lisans Bitiş Tarihi')
                            ->helperText('Boş bırakılırsa süresiz.')
                            ->native(false)
                            ->displayFormat('d.m.Y H:i')
                            ->timezone('Europe/Istanbul'),
                        Forms\Components\TextInput::make('student_limit')
                            ->label('Öğrenci Limiti')
                            ->helperText('Boş bırakılırsa sınırsız.')
                            ->numeric()
                            ->minValue(1),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Kurs')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (School $record): ?string => $record->city),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telefon')
                    ->default('-')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('students_count')
                    ->label('Öğrenci')
                    ->counts('students')
                    ->formatStateUsing(fn ($state, School $record) => $record->student_limit ? "{$state} / {$record->student_limit}" : $state)
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\TextColumn::make('managers_count')
                    ->label('Yönetici')
                    ->counts('managers')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('license_expires_at')
                    ->label('Lisans')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? $state->format('d.m.Y') : 'Süresiz')
                    ->color(fn ($state) => match (true) {
                        $state === null => 'gray',
                        $state->isPast() => 'danger',
                        $state->lte(now()->addDays(30)) => 'warning',
                        default => 'success',
                    })
                    ->default(null)
                    ->sortable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Durum')
                    ->placeholder('Tümü')
                    ->trueLabel('Aktif')
                    ->falseLabel('Pasif'),
                Tables\Filters\Filter::make('license_expired')
                    ->label('Lisansı dolmuş')
                    ->query(fn (Builder $query) => $query->where('license_expires_at', '<', now())),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('name');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ManagersRelationManager::class,
            RelationManagers\StudentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchools::route('/'),
            'create' => Pages\CreateSchool::route('/create'),
            'edit' => Pages\EditSchool::route('/{record}/edit'),
        ];
    }
}
