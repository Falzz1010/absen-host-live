<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\AttendanceCalendarWidget;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        // Hanya tampilkan widget yang kita inginkan, tanpa default widgets
        return [
            \App\Filament\Widgets\GreetingWidget::class,
            \App\Filament\Widgets\StatsOverview::class,
            \App\Filament\Widgets\AttendanceChart::class,
            \App\Filament\Widgets\LeaveStatusChart::class,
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
