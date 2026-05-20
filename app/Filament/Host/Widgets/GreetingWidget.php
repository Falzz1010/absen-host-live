<?php

namespace App\Filament\Host\Widgets;

use Filament\Widgets\Widget;

class GreetingWidget extends Widget
{
    protected static string $view = 'filament.host.widgets.greeting-widget';
    
    protected static ?int $sort = -1; // Tampil paling atas
    
    protected int | string | array $columnSpan = 'full';

    public function getGreeting(): string
    {
        $hour = now()->hour;
        
        if ($hour >= 5 && $hour < 11) {
            return 'Selamat Pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            return 'Selamat Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            return 'Selamat Sore';
        } else {
            return 'Selamat Malam';
        }
    }
    
    public function getIcon(): string
    {
        $hour = now()->hour;
        
        if ($hour >= 5 && $hour < 11) {
            return '🌅'; // Pagi
        } elseif ($hour >= 11 && $hour < 15) {
            return '☀️'; // Siang
        } elseif ($hour >= 15 && $hour < 18) {
            return '🌤️'; // Sore
        } else {
            return '🌙'; // Malam
        }
    }
}
