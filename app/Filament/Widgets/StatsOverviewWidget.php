<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalUsers = User::where('role', 'student')->count();
        
        // Üyeliği bitmeye yakın kullanıcılar (30 gün içinde)
        $expiringSoon = User::where('role', 'student')
            ->whereNotNull('membership_expires_at')
            ->where('membership_expires_at', '>=', now())
            ->where('membership_expires_at', '<=', now()->addDays(30))
            ->count();
        
        // Süresi dolmuş kullanıcılar
        $expired = User::where('role', 'student')
            ->whereNotNull('membership_expires_at')
            ->where('membership_expires_at', '<', now())
            ->count();
        
        // Aktif üyelik (süresi dolmamış)
        $activeMemberships = User::where('role', 'student')
            ->where(function ($query) {
                $query->whereNull('membership_expires_at')
                    ->orWhere('membership_expires_at', '>=', now());
            })
            ->count();

        return [
            Stat::make('Toplam Öğrenci', $totalUsers)
                ->description('Sistemdeki toplam öğrenci sayısı')
                ->descriptionIcon('heroicon-o-users')
                ->color('success')
                ->chart([7, 12, 15, 18, 20, 22, $totalUsers]),
            
            Stat::make('Aktif Üyelik', $activeMemberships)
                ->description('Süresi dolmamış üyelikler')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
            
            Stat::make('Üyeliği Bitmeye Yakın', $expiringSoon)
                ->description('30 gün içinde biten üyelikler')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color('warning'),
            
            Stat::make('Süresi Dolmuş', $expired)
                ->description('Üyelik süresi dolmuş öğrenciler')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
