<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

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
                    })
            ])
            ->headerActions([
                \pxlrbt\FilamentExcel\Actions\Tables\ExportAction::make()
                    ->label('Download Rekap Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->exports([
                        \pxlrbt\FilamentExcel\Exports\ExcelExport::make()
                            ->withFilename(fn() => 'Rekap_Absensi_Host_' . date('d_M_Y'))
                            ->withColumns([
                                \pxlrbt\FilamentExcel\Columns\Column::make('user.name')->heading('Nama Host'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('date')->heading('Tanggal'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('check_in')->heading('Jam Masuk'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('check_out')->heading('Jam Keluar'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('status')->heading('Status Kehadiran'),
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
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make()
                        ->label('Export Baris Terpilih')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('success')
                        ->exports([
                            \pxlrbt\FilamentExcel\Exports\ExcelExport::make()
                                ->withFilename(fn() => 'Absensi_Host_Terpilih_' . date('d_M_Y'))
                                ->withColumns([
                                    \pxlrbt\FilamentExcel\Columns\Column::make('user.name')->heading('Nama Host'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('date')->heading('Tanggal'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('check_in')->heading('Jam Masuk'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('check_out')->heading('Jam Keluar'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('status')->heading('Status'),
                                ]),
                        ]),
                ]),
            ])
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
