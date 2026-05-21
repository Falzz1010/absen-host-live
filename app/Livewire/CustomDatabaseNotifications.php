<?php

namespace App\Livewire;

use Filament\Livewire\DatabaseNotifications as PanelDatabaseNotifications;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class CustomDatabaseNotifications extends PanelDatabaseNotifications
{
    public function getNotificationsQuery(): Builder|Relation
    {
        /** @phpstan-ignore-next-line */
        return $this->getUser()->notifications()->where('data', 'like', '%"format":"filament"%');
    }
}
