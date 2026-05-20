<?php

namespace App\Filament\Host\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    
    protected static ?string $title = 'Dashboard';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Host\Widgets\GreetingWidget::class,
            \App\Filament\Host\Widgets\QuickAttendanceWidget::class,
            \App\Filament\Host\Widgets\HostStatsWidget::class,
            \App\Filament\Host\Widgets\HostAttendanceTable::class,
        ];
    }
    
    public function getColumns(): int | string | array
    {
        return 2;
    }
}
