<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Columns\Column;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Absensi';

    protected static ?string $modelLabel = 'Absensi';

    protected static ?string $pluralModelLabel = 'Absensi';

    protected static ?int $navigationSort = 2;

    // Authorization methods
    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_attendances');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create_attendances');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit_attendances');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->can('delete_attendances');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->can('delete_attendances');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Host')
                    ->required()
                    ->searchable(),
                Forms\Components\DatePicker::make('date')
                    ->label('Tanggal')
                    ->required()
                    ->default(now()),
                Forms\Components\TimePicker::make('check_in')
                    ->label('Jam Masuk')
                    ->seconds(false),
                Forms\Components\TimePicker::make('check_out')
                    ->label('Jam Keluar')
                    ->seconds(false),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'hadir' => 'Hadir',
                        'telat' => 'Telat',
                        'izin' => 'Izin',
                        'cuti' => 'Cuti',
                    ])
                    ->required()
                    ->default('hadir'),
                Forms\Components\Section::make('Data Audit & Keamanan')
                    ->description('Informasi deteksi lokasi GPS, IP, dan perangkat saat melakukan absensi.')
                    ->schema([
                        Forms\Components\TextInput::make('ip_address')
                            ->label('IP Address')
                            ->disabled(),
                        Forms\Components\TextInput::make('device')
                            ->label('Perangkat/Browser')
                            ->disabled(),
                        Forms\Components\TextInput::make('latitude_in')
                            ->label('Latitude Check In')
                            ->disabled(),
                        Forms\Components\TextInput::make('longitude_in')
                            ->label('Longitude Check In')
                            ->disabled(),
                        Forms\Components\TextInput::make('latitude_out')
                            ->label('Latitude Check Out')
                            ->disabled(),
                        Forms\Components\TextInput::make('longitude_out')
                            ->label('Longitude Check Out')
                            ->disabled(),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->visible(fn ($record) => $record !== null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Host')
                    ->searchable()
                    ->sortable(),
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
                Tables\Columns\TextColumn::make('gps_location')
                    ->label('Lokasi GPS')
                    ->html()
                    ->getStateUsing(function ($record) {
                        $html = '';
                        if ($record->latitude_in && $record->longitude_in) {
                            $html .= '<a href="https://www.google.com/maps/search/?api=1&query='.$record->latitude_in.','.$record->longitude_in.'" target="_blank" class="inline-flex items-center text-xs font-semibold text-success-600 dark:text-success-400 hover:underline">
                                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                In
                            </a>';
                        }
                        if ($record->latitude_out && $record->longitude_out) {
                            if ($html !== '') {
                                $html .= ' | ';
                            }
                            $html .= '<a href="https://www.google.com/maps/search/?api=1&query='.$record->latitude_out.','.$record->longitude_out.'" target="_blank" class="inline-flex items-center text-xs font-semibold text-primary-600 dark:text-primary-400 hover:underline">
                                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Out
                            </a>';
                        }

                        return $html ?: '<span class="text-xs text-gray-400">-</span>';
                    }),
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('device')
                    ->label('Perangkat')
                    ->limit(25)
                    ->tooltip(fn ($state) => $state)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Host'),
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('date_until')->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn ($query, $date) => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['date_until'],
                                fn ($query, $date) => $query->whereDate('date', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Download Rekap Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->exports([
                        ExcelExport::make()
                            ->withFilename(fn () => 'Rekap_Absensi_Host_'.date('d_M_Y'))
                            ->withColumns([
                                Column::make('user.name')->heading('Nama Host'),
                                Column::make('date')->heading('Tanggal'),
                                Column::make('check_in')->heading('Jam Masuk'),
                                Column::make('check_out')->heading('Jam Keluar'),
                                Column::make('status')->heading('Status Kehadiran'),
                            ]),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    ExportBulkAction::make()
                        ->label('Export Baris Terpilih')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('success')
                        ->exports([
                            ExcelExport::make()
                                ->withFilename(fn () => 'Absensi_Host_Terpilih_'.date('d_M_Y'))
                                ->withColumns([
                                    Column::make('user.name')->heading('Nama Host'),
                                    Column::make('date')->heading('Tanggal'),
                                    Column::make('check_in')->heading('Jam Masuk'),
                                    Column::make('check_out')->heading('Jam Keluar'),
                                    Column::make('status')->heading('Status'),
                                ]),
                        ]),
                ]),
            ])
            ->poll('10s')
            ->defaultSort('date', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }
}
