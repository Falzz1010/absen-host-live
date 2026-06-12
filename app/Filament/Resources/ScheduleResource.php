<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Models\Schedule;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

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
                            ->required()
                            ->rules([
                                fn (Forms\Get $get, ?Schedule $record): \Closure => function (string $attribute, $value, \Closure $fail) use ($get, $record) {
                                    $userId = $get('user_id');
                                    if (! $userId) {
                                        return;
                                    }

                                    $query = Schedule::where('user_id', $userId)
                                        ->whereDate('date', $value);

                                    if ($record) {
                                        $query->where('id', '!=', $record->id);
                                    }

                                    if ($query->exists()) {
                                        $fail('Host sudah memiliki jadwal lain pada tanggal ini.');
                                    }
                                },
                            ]),
                        Forms\Components\Select::make('shift')
                            ->label('Pilih Shift')
                            ->options([
                                'tengah_malam' => '🌑 Shift 1 - Tengah Malam (00:00 - 06:00)',
                                'pagi' => '🌅 Shift 2 - Pagi (06:00 - 12:00)',
                                'magrib' => '🌆 Shift 3 - Magrib (12:00 - 18:00)',
                                'malam' => '🌙 Shift 4 - Malam (18:00 - 00:00)',
                                'custom' => '⚙️ Custom (Atur Jam Sendiri)',
                            ])
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Auto-fill waktu berdasarkan shift
                                match ($state) {
                                    'tengah_malam' => [
                                        $set('start_time', '00:00'),
                                        $set('end_time', '06:00'),
                                    ],
                                    'pagi' => [
                                        $set('start_time', '06:00'),
                                        $set('end_time', '12:00'),
                                    ],
                                    'magrib' => [
                                        $set('start_time', '12:00'),
                                        $set('end_time', '18:00'),
                                    ],
                                    'malam' => [
                                        $set('start_time', '18:00'),
                                        $set('end_time', '00:00'),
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
                            ->disabled(fn ($get) => $get('shift') !== 'custom')
                            ->rules([
                                fn (Forms\Get $get): \Closure => function (string $attribute, $value, \Closure $fail) use ($get) {
                                    $startTime = $get('start_time');
                                    if ($startTime && $value && $value <= $startTime) {
                                        $fail('Jam keluar harus lebih lambat dari jam masuk.');
                                    }
                                },
                            ]),
                        Forms\Components\Textarea::make('note')
                            ->label('Catatan (Opsional)')
                            ->columnSpanFull(),
                    ])->columns(2),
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
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'tengah_malam' => 'Shift 1',
                        'pagi' => 'Shift 2',
                        'magrib' => 'Shift 3',
                        'malam' => 'Shift 4',
                        'custom' => 'Custom',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'tengah_malam' => 'info',
                        'pagi' => 'success',
                        'magrib' => 'warning',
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
                Tables\Filters\SelectFilter::make('shift')
                    ->label('Filter Shift')
                    ->options([
                        'tengah_malam' => '🌑 Shift 1 - Tengah Malam',
                        'pagi' => '🌅 Shift 2 - Pagi',
                        'magrib' => '🌆 Shift 3 - Magrib',
                        'malam' => '🌙 Shift 4 - Malam',
                        'custom' => '⚙️ Custom',
                    ]),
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
                        ->action(function (Collection $records) {
                            // Ambil semua user_id unik dan target tanggal unik
                            $userIds = $records->pluck('user_id')->unique()->toArray();
                            $targetDates = $records->map(fn ($r) => Carbon::parse($r->date)->addDays(7)->toDateString())->unique()->toArray();

                            // Query 1 kali untuk mendapatkan jadwal yang sudah ada (mencegah Query in Loop - Eloquent Best Practices)
                            $existingSchedules = Schedule::whereIn('user_id', $userIds)
                                ->whereIn('date', $targetDates)
                                ->get()
                                ->groupBy(fn ($s) => $s->user_id.'_'.Carbon::parse($s->date)->toDateString());

                            $toInsert = [];

                            foreach ($records as $schedule) {
                                $newDate = Carbon::parse($schedule->date)->addDays(7);
                                $key = $schedule->user_id.'_'.$newDate->toDateString();

                                // Cek dalam memory collection, bukan query database lagi
                                if (! $existingSchedules->has($key)) {
                                    $toInsert[] = [
                                        'user_id' => $schedule->user_id,
                                        'date' => $newDate->toDateString(),
                                        'shift' => $schedule->shift,
                                        'start_time' => $schedule->start_time,
                                        'end_time' => $schedule->end_time,
                                        'note' => $schedule->note,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                }
                            }

                            $createdCount = 0;
                            if (! empty($toInsert)) {
                                Schedule::insert($toInsert);
                                $createdCount = count($toInsert);
                            }

                            Notification::make()
                                ->title("Berhasil menyalin $createdCount jadwal ke minggu depan!")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->poll('10s');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSchedules::route('/'),
        ];
    }
}
