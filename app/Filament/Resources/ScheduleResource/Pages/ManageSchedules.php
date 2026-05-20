<?php

namespace App\Filament\Resources\ScheduleResource\Pages;

use App\Filament\Resources\ScheduleResource;
use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageSchedules extends ManageRecords
{
    protected static string $resource = ScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('bulk_schedule_editor')
                ->label('Atur Jadwal Bulk (Multi Host)')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->modalHeading('Atur Jadwal Banyak Host Sekaligus')
                ->modalDescription('Atur jadwal untuk beberapa host dalam 1 form. Setiap host bisa punya jadwal berbeda.')
                ->modalWidth('7xl')
                ->form([
                    DatePicker::make('start_date')
                        ->label('Tanggal Mulai (Senin)')
                        ->default(now()->startOfWeek())
                        ->required()
                        ->columnSpanFull(),
                    
                    Section::make('Host 1')
                        ->schema([
                            Select::make('host_1_id')
                                ->label('Pilih Host')
                                ->options(User::role('host')->pluck('name', 'id'))
                                ->searchable(),
                            Grid::make(7)->schema([
                                Select::make('host_1_day_1')->label('Sen')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_1_day_2')->label('Sel')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_1_day_3')->label('Rab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_1_day_4')->label('Kam')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_1_day_5')->label('Jum')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_1_day_6')->label('Sab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_1_day_7')->label('Min')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                            ]),
                        ])->collapsible(),
                    
                    Section::make('Host 2')
                        ->schema([
                            Select::make('host_2_id')
                                ->label('Pilih Host')
                                ->options(User::role('host')->pluck('name', 'id'))
                                ->searchable(),
                            Grid::make(7)->schema([
                                Select::make('host_2_day_1')->label('Sen')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_2_day_2')->label('Sel')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_2_day_3')->label('Rab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_2_day_4')->label('Kam')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_2_day_5')->label('Jum')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_2_day_6')->label('Sab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_2_day_7')->label('Min')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                            ]),
                        ])->collapsible(),
                    
                    Section::make('Host 3')
                        ->schema([
                            Select::make('host_3_id')
                                ->label('Pilih Host')
                                ->options(User::role('host')->pluck('name', 'id'))
                                ->searchable(),
                            Grid::make(7)->schema([
                                Select::make('host_3_day_1')->label('Sen')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_3_day_2')->label('Sel')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_3_day_3')->label('Rab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_3_day_4')->label('Kam')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_3_day_5')->label('Jum')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_3_day_6')->label('Sab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_3_day_7')->label('Min')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                            ]),
                        ])->collapsible(),
                    
                    Section::make('Host 4')
                        ->schema([
                            Select::make('host_4_id')
                                ->label('Pilih Host')
                                ->options(User::role('host')->pluck('name', 'id'))
                                ->searchable(),
                            Grid::make(7)->schema([
                                Select::make('host_4_day_1')->label('Sen')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_4_day_2')->label('Sel')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_4_day_3')->label('Rab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_4_day_4')->label('Kam')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_4_day_5')->label('Jum')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_4_day_6')->label('Sab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_4_day_7')->label('Min')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                            ]),
                        ])->collapsible(),
                    
                    Section::make('Host 5')
                        ->schema([
                            Select::make('host_5_id')
                                ->label('Pilih Host')
                                ->options(User::role('host')->pluck('name', 'id'))
                                ->searchable(),
                            Grid::make(7)->schema([
                                Select::make('host_5_day_1')->label('Sen')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_5_day_2')->label('Sel')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_5_day_3')->label('Rab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_5_day_4')->label('Kam')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_5_day_5')->label('Jum')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_5_day_6')->label('Sab')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                                Select::make('host_5_day_7')->label('Min')->options(['' => '-', 'pagi' => 'Pagi', 'siang' => 'Siang', 'malam' => 'Malam']),
                            ]),
                        ])->collapsible(),
                ])
                ->action(function (array $data) {
                    $startDate = Carbon::parse($data['start_date']);
                    $totalCreated = 0;
                    
                    // Loop untuk 5 host
                    for ($hostNum = 1; $hostNum <= 5; $hostNum++) {
                        $hostIdKey = "host_{$hostNum}_id";
                        $userId = $data[$hostIdKey] ?? null;
                        
                        if (!$userId) continue; // Skip jika host tidak dipilih
                        
                        // Loop untuk 7 hari
                        for ($day = 1; $day <= 7; $day++) {
                            $dayKey = "host_{$hostNum}_day_{$day}";
                            $shift = $data[$dayKey] ?? null;
                            
                            if (empty($shift)) continue; // Skip jika tidak ada shift
                            
                            $currentDate = $startDate->copy()->addDays($day - 1);
                            
                            // Hapus jadwal lama
                            Schedule::where('user_id', $userId)
                                ->whereDate('date', $currentDate)
                                ->delete();
                            
                            // Tentukan jam
                            [$startTime, $endTime] = match ($shift) {
                                'pagi' => ['08:00', '16:00'],
                                'siang' => ['14:00', '22:00'],
                                'malam' => ['19:00', '23:00'],
                                default => [null, null],
                            };
                            
                            Schedule::create([
                                'user_id' => $userId,
                                'date' => $currentDate,
                                'shift' => $shift,
                                'start_time' => $startTime,
                                'end_time' => $endTime,
                            ]);
                            
                            $totalCreated++;
                        }
                    }
                    
                    Notification::make()
                        ->title("Berhasil membuat $totalCreated jadwal!")
                        ->success()
                        ->send();
                }),
                
            Actions\CreateAction::make()->label('Tambah Jadwal (Harian)'),
        ];
    }
}
