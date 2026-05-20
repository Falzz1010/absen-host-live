<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Filament\Resources\ScheduleResource\RelationManagers;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Jadwal Host';
    protected static ?string $modelLabel = 'Jadwal';
    protected static ?string $pluralModelLabel = 'Jadwal Host';

    // Authorization methods
    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_schedules');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create_schedules');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit_schedules');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->can('delete_schedules');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->can('delete_schedules');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Host')
                            ->relationship('user', 'name', fn ($query) => $query->role('host'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('date')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('shift')
                            ->label('Pilih Shift')
                            ->options([
                                'pagi' => '🌅 Pagi (08:00 - 16:00)',
                                'siang' => '☀️ Siang (14:00 - 22:00)',
                                'malam' => '🌙 Malam (19:00 - 23:00)',
                                'custom' => '⚙️ Custom (Atur Jam Sendiri)',
                            ])
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Auto-fill waktu berdasarkan shift
                                match ($state) {
                                    'pagi' => [
                                        $set('start_time', '08:00'),
                                        $set('end_time', '16:00'),
                                    ],
                                    'siang' => [
                                        $set('start_time', '14:00'),
                                        $set('end_time', '22:00'),
                                    ],
                                    'malam' => [
                                        $set('start_time', '19:00'),
                                        $set('end_time', '23:00'),
                                    ],
                                    'custom' => [
                                        $set('start_time', null),
                                        $set('end_time', null),
                                    ],
                                    default => null,
                                };
                            }),
                        Forms\Components\TimePicker::make('start_time')
                            ->label('Jam Masuk')
                            ->seconds(false)
                            ->required()
                            ->disabled(fn ($get) => $get('shift') !== 'custom'),
                        Forms\Components\TimePicker::make('end_time')
                            ->label('Jam Keluar')
                            ->seconds(false)
                            ->required()
                            ->disabled(fn ($get) => $get('shift') !== 'custom'),
                        Forms\Components\Textarea::make('note')
                            ->label('Catatan (Opsional)')
                            ->columnSpanFull(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Host')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('shift')
                    ->label('Shift')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pagi' => 'success',
                        'siang' => 'warning',
                        'malam' => 'danger',
                        'custom' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('start_time')
                    ->label('Masuk')
                    ->time('H:i'),
                Tables\Columns\TextColumn::make('end_time')
                    ->label('Keluar')
                    ->time('H:i'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Filter Host')
                    ->relationship('user', 'name', fn ($query) => $query->role('host')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('copy_to_next_week')
                        ->label('Salin ke Minggu Depan')
                        ->icon('heroicon-o-document-duplicate')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Salin Jadwal ke Minggu Depan')
                        ->modalDescription('Jadwal yang ditandai akan diduplikat untuk 7 hari ke depan dari tanggal jadwal tersebut.')
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
                            $createdCount = 0;
                            foreach ($records as $schedule) {
                                $newDate = \Carbon\Carbon::parse($schedule->date)->addDays(7);
                                
                                // Cek apakah sudah ada jadwal di hari tersebut
                                $exists = \App\Models\Schedule::where('user_id', $schedule->user_id)
                                    ->whereDate('date', $newDate)
                                    ->exists();
                                    
                                if (!$exists) {
                                    \App\Models\Schedule::create([
                                        'user_id' => $schedule->user_id,
                                        'date' => $newDate,
                                        'shift' => $schedule->shift,
                                        'start_time' => $schedule->start_time,
                                        'end_time' => $schedule->end_time,
                                        'note' => $schedule->note,
                                    ]);
                                    $createdCount++;
                                }
                            }
                            
                            \Filament\Notifications\Notification::make()
                                ->title("Berhasil menyalin $createdCount jadwal ke minggu depan!")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSchedules::route('/'),
        ];
    }
}
