<?php

namespace App\Filament\Host\Widgets;

use App\Models\Attendance;
use App\Models\Leave;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HostStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        
        // Hitung absensi, hadir, dan telat bulan ini dalam 1 kueri tunggal (Eloquent Best Practices)
        $attendanceStats = Attendance::where('user_id', $user->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->selectRaw("
                count(*) as total,
                count(case when status = 'hadir' then 1 end) as present,
                count(case when status = 'telat' then 1 end) as late
            ")
            ->first();

        $attendanceThisMonth = $attendanceStats->total ?? 0;
        $presentThisMonth = $attendanceStats->present ?? 0;
        $lateThisMonth = $attendanceStats->late ?? 0;
            
        // Hitung izin/cuti pending
        $pendingLeaves = Leave::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        return [
            Stat::make('Absensi Bulan Ini', $attendanceThisMonth . ' hari')
                ->description('Total kehadiran bulan ' . now()->format('F'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),
                
            Stat::make('Hadir', $presentThisMonth . ' hari')
                ->description('Tepat waktu bulan ini')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
                
            Stat::make('Telat', $lateThisMonth . ' hari')
                ->description('Terlambat bulan ini')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
                
            Stat::make('Izin/Cuti Pending', $pendingLeaves)
                ->description('Menunggu persetujuan')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
        ];
    }
}
