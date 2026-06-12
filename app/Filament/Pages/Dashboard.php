<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AttendanceChart;
use App\Filament\Widgets\GreetingWidget;
use App\Filament\Widgets\LeaveStatusChart;
use App\Filament\Widgets\StatsOverview;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        // Hanya tampilkan widget yang kita inginkan, tanpa default widgets
        return [
            GreetingWidget::class,
            StatsOverview::class,
            AttendanceChart::class,
            LeaveStatusChart::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('openCalendar')
                ->label('Buka Kalender Absensi')
                ->icon('heroicon-o-calendar-days')
                ->color('success')
                ->modalHeading('Kalender Kehadiran Host')
                ->modalWidth('7xl') // Biar kalendernya lega di dalam modal
                ->modalSubmitAction(false) // Hilangkan tombol submit
                ->modalCancelActionLabel('Tutup')
                ->modalContent(view('filament.pages.calendar-modal')),
        ];
    }
}
