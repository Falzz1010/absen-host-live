<?php

namespace App\Filament\Host\Widgets;

use App\Models\Attendance;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Livewire\Attributes\On;

class HostAttendanceTable extends BaseWidget
{
    #[On('attendance-updated')]
    public function refreshTable(): void
    {
        // This method is triggered by the attendance-updated event to refresh the table.
    }

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Riwayat Absensi Terbaru')
            ->query(
                Attendance::query()
                    ->where('user_id', auth()->id())
                    ->latest('date')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('check_in')
                    ->label('Check In')
                    ->time('H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('check_out')
                    ->label('Check Out')
                    ->time('H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hadir' => 'success',
                        'telat' => 'warning',
                        'izin' => 'info',
                        'cuti' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->actions([
                // Tidak ada action, host hanya lihat di table widget
            ]);
    }
}
