<?php

namespace App\Filament\Host\Resources\AttendanceResource\Pages;

use App\Filament\Host\Resources\AttendanceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAttendance extends CreateRecord
{
    protected static string $resource = AttendanceResource::class;
}
