<?php

namespace App\Filament\Host\Resources\LeaveHistoryResource\Pages;

use App\Filament\Host\Resources\LeaveHistoryResource;
use Filament\Resources\Pages\ListRecords;

class ListLeaveHistories extends ListRecords
{
    protected static string $resource = LeaveHistoryResource::class;

    protected static ?string $title = 'Riwayat Izin & Cuti';

    protected function getHeaderActions(): array
    {
        return [];
    }
}
