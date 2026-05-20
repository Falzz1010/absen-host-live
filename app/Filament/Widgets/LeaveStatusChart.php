<?php

namespace App\Filament\Widgets;

use App\Models\Leave;
use Filament\Widgets\ChartWidget;

class LeaveStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Izin & Cuti';
    
    protected static string $color = 'warning';

    protected static ?string $pollingInterval = '15s';

    protected int | string | array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        // Hitung rekap tipe cuti dalam 1 kueri tunggal (Eloquent Best Practices)
        $leaveStats = Leave::selectRaw("
            count(case when type = 'izin' then 1 end) as izin,
            count(case when type = 'cuti' then 1 end) as cuti
        ")->first();

        $izinCount = $leaveStats->izin ?? 0;
        $cutiCount = $leaveStats->cuti ?? 0;

        return [
            'datasets' => [
                [
                    'label' => 'Tipe Pengajuan',
                    'data' => [$izinCount, $cutiCount],
                    'backgroundColor' => [
                        '#fbbf24', // Amber for Izin
                        '#f87171', // Red for Cuti
                    ],
                ],
            ],
            'labels' => ['Izin', 'Sakit / Cuti'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
