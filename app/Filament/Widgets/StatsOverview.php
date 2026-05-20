<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Leave;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        // Hitung status absensi hari ini dalam 1 kueri tunggal (Eloquent Best Practices)
        $todayStats = Attendance::today()
            ->selectRaw("
                count(case when status = 'hadir' then 1 end) as present,
                count(case when status = 'telat' then 1 end) as late
            ")
            ->first();

        $hadirCount = $todayStats->present ?? 0;
        $telatCount = $todayStats->late ?? 0;

        return [
            Stat::make('Total Host', User::role('host')->count())
                ->description('Total host terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
            Stat::make('Hadir Hari Ini', $hadirCount)
                ->description('Host hadir tepat waktu')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Terlambat', $telatCount)
                ->description('Host datang terlambat')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
            Stat::make('Pending Izin', \App\Models\Leave::where('status', 'pending')->count())
                ->description('Menunggu persetujuan')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
        ];
    }
}
