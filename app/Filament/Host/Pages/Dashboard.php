<?php

namespace App\Filament\Host\Pages;

use App\Filament\Host\Widgets\GreetingWidget;
use App\Filament\Host\Widgets\HostAttendanceTable;
use App\Filament\Host\Widgets\HostStatsWidget;
use App\Filament\Host\Widgets\LeaveHistoryWidget;
use App\Filament\Host\Widgets\QuickAttendanceWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Dashboard';

    public function getWidgets(): array
    {
        return [
            GreetingWidget::class,
            QuickAttendanceWidget::class,
            HostStatsWidget::class,
            LeaveHistoryWidget::class,
            HostAttendanceTable::class,
        ];
    }

    public function getColumns(): int|string|array
    {
        return 2;
    }
}
