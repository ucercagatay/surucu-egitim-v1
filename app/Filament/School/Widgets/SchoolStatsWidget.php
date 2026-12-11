<?php

namespace App\Filament\School\Widgets;

use App\Models\ExamResult;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $school = auth()->user()->school;
        $students = $school->students();

        $total = (clone $students)->count();
        $active = (clone $students)
            ->where(fn ($q) => $q->whereNull('membership_expires_at')->orWhere('membership_expires_at', '>=', now()))
            ->count();
        $expiringSoon = (clone $students)
            ->whereBetween('membership_expires_at', [now(), now()->addDays(30)])
            ->count();

        $recentResults = ExamResult::whereHas('user', fn ($q) => $q->where('school_id', $school->id))
            ->where('completed_at', '>=', now()->subDays(30));
        $attempts = (clone $recentResults)->count();
        $passed = (clone $recentResults)->where('status', 'passed')->count();

        return [
            Stat::make('Toplam Öğrenci', $school->student_limit ? "{$total} / {$school->student_limit}" : $total)
                ->description('Kursunuza kayıtlı öğrenciler')
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Aktif Üyelik', $active)
                ->description($expiringSoon . ' öğrencinin üyeliği 30 gün içinde bitiyor')
                ->descriptionIcon('heroicon-o-clock')
                ->color($expiringSoon > 0 ? 'warning' : 'success'),
            Stat::make('Son 30 Gün Deneme', $attempts)
                ->description($attempts ? '%' . round($passed / $attempts * 100) . ' başarı oranı' : 'Henüz deneme yok')
                ->descriptionIcon('heroicon-o-trophy')
                ->color('success'),
            Stat::make('Lisans', $school->license_expires_at?->format('d.m.Y') ?? 'Süresiz')
                ->description('Kurs hesabınızın bitiş tarihi')
                ->descriptionIcon('heroicon-o-key')
                ->color('gray'),
        ];
    }
}
