<?php

namespace App\Filament\School\Resources;

use App\Filament\Resources\UserResource\RelationManagers\CompletedLessonsRelationManager;
use App\Filament\Resources\UserResource\RelationManagers\ExamHistoryRelationManager;
use App\Filament\School\Concerns\BelongsToCurrentSchool;
use App\Filament\School\Resources\StudentResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class StudentResource extends Resource
{
    use BelongsToCurrentSchool;

    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $modelLabel = 'Öğrenci';

    protected static ?string $pluralModelLabel = 'Öğrenciler';

    protected static ?string $navigationLabel = 'Öğrenciler';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'ogrenciler';

    /**
     * Only this school's students; records of other schools resolve to 404.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('role', User::ROLE_STUDENT)
            ->where('school_id', static::currentSchoolId());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Öğrenci Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Ad Soyad')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('E-posta')
                            ->helperText('Öğrenci bu e-posta ile giriş yapar.')
                            ->email()
                            ->required()
                            ->unique(table: 'users', column: 'email', ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->label('Telefon')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('05XX XXX XX XX'),
                        Forms\Components\TextInput::make('password')
                            ->label('Şifre')
                            ->password()
                            ->revealable()
                            ->helperText(fn (string $context): ?string => $context === 'edit' ? 'Değiştirmek istemiyorsanız boş bırakın.' : null)
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Üyelik')
                    ->schema([
                        Forms\Components\DateTimePicker::make('membership_expires_at')
                            ->label('Üyelik Bitiş Tarihi')
                            ->helperText('Bu tarihten sonra öğrenci sisteme giremez. Boş bırakılırsa süresiz.')
                            ->native(false)
                            ->displayFormat('d.m.Y H:i')
                            ->timezone('Europe/Istanbul')
                            ->default(now()->addMonths(3)),
                        Forms\Components\Toggle::make('is_sms_approved')
                            ->label('SMS Onayı')
                            ->helperText('Öğrenci SMS almayı kabul ediyor mu?')
                            ->default(false),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Ad Soyad')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-posta')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telefon')
                    ->searchable()
                    ->default('-'),
                Tables\Columns\TextColumn::make('membership_expires_at')
                    ->label('Üyelik')
                    ->badge()
                    ->sortable()
                    ->formatStateUsing(function ($state) {
                        if (! $state) {
                            return 'Süresiz';
                        }
                        $daysLeft = (int) now()->diffInDays($state, false);
                        if ($state->isPast()) {
                            return 'Süresi Dolmuş';
                        }

                        return $daysLeft === 0 ? 'Bugün Bitiyor' : $daysLeft . ' gün kaldı';
                    })
                    ->color(function ($state) {
                        if (! $state) {
                            return 'gray';
                        }
                        if ($state->isPast()) {
                            return 'danger';
                        }

                        return now()->diffInDays($state, false) <= 30 ? 'warning' : 'success';
                    })
                    ->default(null),
                Tables\Columns\TextColumn::make('exam_results_count')
                    ->label('Deneme Sınavı')
                    ->counts('examResults')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_sms_approved')
                    ->label('SMS')
                    ->boolean()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Kayıt')
                    ->dateTime('d.m.Y')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('active_membership')
                    ->label('Üyelik Durumu')
                    ->placeholder('Tümü')
                    ->trueLabel('Aktif')
                    ->falseLabel('Süresi Dolmuş')
                    ->queries(
                        true: fn (Builder $query) => $query->where(fn (Builder $q) => $q
                            ->whereNull('membership_expires_at')
                            ->orWhere('membership_expires_at', '>=', now())),
                        false: fn (Builder $query) => $query->where('membership_expires_at', '<', now()),
                    ),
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
            CompletedLessonsRelationManager::class,
            ExamHistoryRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
