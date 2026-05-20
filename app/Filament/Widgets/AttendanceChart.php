<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;

class AttendanceChart extends ChartWidget
{
    protected static ?string $heading = 'Analisis Kehadiran (7 Hari Terakhir)';
    
    protected static string $color = 'info';

    protected static ?string $pollingInterval = '15s';

    protected int | string | array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        // Ambil semua data seminggu terakhir dalam 1 kali query
        $attendances = Attendance::select(['date', 'status'])
            ->where('date', '>=', now()->subDays(6)->startOfDay())
            ->get()
            ->groupBy(fn ($item) => $item->date->format('Y-m-d'));

        for ($i = 6; $i >= 0; $i--) {
            $dateString = now()->subDays($i)->format('Y-m-d');
            $dayData = $attendances->get($dateString, collect());
            
            $hadirData[] = $dayData->where('status', 'hadir')->count();
            $telatData[] = $dayData->where('status', 'telat')->count();
            
            $labels[] = now()->subDays($i)->format('d M');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Tepat Waktu',
                    'data' => $hadirData,
                    'borderColor' => '#10b981', // Emerald
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Terlambat',
                    'data' => $telatData,
                    'borderColor' => '#f43f5e', // Rose
                    'backgroundColor' => 'rgba(244, 63, 94, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
