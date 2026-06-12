<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\HostPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    HostPanelProvider::class,
];
