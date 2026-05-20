<?php

namespace App\Filament\Host\Resources\LeaveResource\Pages;

use App\Filament\Host\Resources\LeaveResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLeave extends CreateRecord
{
    protected static string $resource = LeaveResource::class;
}
