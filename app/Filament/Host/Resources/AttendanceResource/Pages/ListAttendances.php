<?php

namespace App\Filament\Host\Resources\AttendanceResource\Pages;

use App\Filament\Host\Resources\AttendanceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Tombol create dihapus karena host absen via dashboard
            // Actions\CreateAction::make(),
        ];
    }
}
