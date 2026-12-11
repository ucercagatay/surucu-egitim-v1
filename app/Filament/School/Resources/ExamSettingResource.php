<?php

namespace App\Filament\School\Resources;

use App\Filament\School\Concerns\BelongsToCurrentSchool;
use App\Filament\School\Resources\ExamSettingResource\Pages;
use App\Models\Exam;
use App\Models\SchoolExamSetting;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Exams and their questions are global (entered in /admin). A school can switch
 * an exam off for its students and override its duration, question count and passing score.
 */
class ExamSettingResource extends Resource
{
    use BelongsToCurrentSchool;

    protected static ?string $model = Exam::class;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $modelLabel = 'Sınav';

    protected static ?string $pluralModelLabel = 'Sınav Ayarları';

    protected static ?string $navigationLabel = 'Sınav Ayarları';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'sinav-ayarlari';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('questions')
            ->with(['schoolSettings' => fn ($query) => $query->where('school_id', static::currentSchoolId())]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        $setting = fn (Exam $record, string $key) => $record->settingsForSchool(static::currentSchoolId())[$key];

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Sınav')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn (Exam $record): ?string => $record->description ? str($record->description)->limit(80) : null),
                Tables\Columns\TextColumn::make('questions_count')
                    ->label('Soru Havuzu')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('time_limit')
                    ->label('Süre')
                    ->state(fn (Exam $record) => $setting($record, 'time_limit') . ' dk'),
                Tables\Columns\TextColumn::make('question_limit')
                    ->label('Soru Sayısı')
                    ->state(fn (Exam $record) => $setting($record, 'question_limit') ?: 'Tümü'),
                Tables\Columns\TextColumn::make('passing_score')
                    ->label('Geçme Notu')
                    ->state(fn (Exam $record) => '%' . $setting($record, 'passing_score'))
                    ->badge()
                    ->color('success'),
                Tables\Columns\IconColumn::make('school_active')
                    ->label('Öğrencilere Açık')
                    ->state(fn (Exam $record): bool => $record->schoolSettings->first()?->is_active ?? true)
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\Action::make('configure')
                    ->label('Ayarla')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->modalHeading(fn (Exam $record): string => $record->title . ' — Kurs Ayarları')
                    ->modalDescription('Boş bıraktığınız alanlarda genel sınav ayarı kullanılır.')
                    ->fillForm(fn (Exam $record): array => [
                        'is_active' => $record->schoolSettings->first()?->is_active ?? true,
                        'time_limit' => $record->schoolSettings->first()?->time_limit,
                        'question_limit' => $record->schoolSettings->first()?->question_limit,
                        'passing_score' => $record->schoolSettings->first()?->passing_score,
                    ])
                    ->form(fn (Exam $record): array => [
                        Forms\Components\Toggle::make('is_active')
                            ->label('Bu sınav öğrencilerime açık')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('time_limit')
                            ->label('Süre (dakika)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(600)
                            ->placeholder("Genel: {$record->time_limit} dk"),
                        Forms\Components\TextInput::make('question_limit')
                            ->label('Soru Sayısı')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(max(1, $record->questions_count))
                            ->placeholder('Genel: ' . ($record->question_limit ?: 'Tümü'))
                            ->helperText("Havuzda {$record->questions_count} soru var; her denemede rastgele seçilir."),
                        Forms\Components\TextInput::make('passing_score')
                            ->label('Geçme Notu (%)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(100)
                            ->placeholder("Genel: %{$record->passing_score}"),
                    ])
                    ->action(function (Exam $record, array $data): void {
                        SchoolExamSetting::updateOrCreate(
                            ['school_id' => static::currentSchoolId(), 'exam_id' => $record->id],
                            [
                                'is_active' => (bool) $data['is_active'],
                                'time_limit' => filled($data['time_limit']) ? (int) $data['time_limit'] : null,
                                'question_limit' => filled($data['question_limit']) ? (int) $data['question_limit'] : null,
                                'passing_score' => filled($data['passing_score']) ? (int) $data['passing_score'] : null,
                            ],
                        );

                        Notification::make()->title('Sınav ayarları kaydedildi')->success()->send();
                    }),
            ])
            ->paginated(false);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExamSettings::route('/'),
        ];
    }
}
