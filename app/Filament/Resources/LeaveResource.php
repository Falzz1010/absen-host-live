<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeaveResource\Pages;
use App\Models\Leave;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class LeaveResource extends Resource
{
    protected static ?string $model = Leave::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationLabel = 'Izin & Cuti';

    protected static ?string $modelLabel = 'Izin & Cuti';

    protected static ?string $pluralModelLabel = 'Izin & Cuti';

    protected static ?int $navigationSort = 3;

    // Authorization methods
    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_leaves');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create_leaves');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit_leaves');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->can('delete_leaves');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->can('delete_leaves');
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
                Forms\Components\Select::make('type')
                    ->label('Jenis')
                    ->options([
                        'izin' => 'Izin',
                        'cuti' => 'Cuti',
                    ])
                    ->required(),
                Forms\Components\DatePicker::make('start_date')
                    ->label('Tanggal Mulai')
                    ->required(),
                Forms\Components\DatePicker::make('end_date')
                    ->label('Tanggal Selesai')
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->label('Keterangan')
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ])
                    ->default('pending'),
                Forms\Components\Section::make('Dokumen Pendukung')
                    ->description('Foto surat keterangan atau bukti izin lainnya.')
                    ->schema([
                        Forms\Components\FileUpload::make('attachment')
                            ->label('File Lampiran')
                            ->disk('public')
                            ->directory('leaves')
                            ->image()
                            ->imageEditor()
                            ->previewable()
                            ->downloadable(),
                    ])
                    ->collapsible(),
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
                Tables\Columns\TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'izin' => 'primary',
                        'cuti' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Durasi (Hari)'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\ImageColumn::make('attachment')
                    ->label('Lampiran')
                    ->disk('public')
                    ->square() // Kotak agar terlihat lebih seperti dokumen
                    ->size(60)
                    ->openUrlInNewTab() // Klik untuk lihat full
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diajukan Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'izin' => 'Izin',
                        'cuti' => 'Cuti',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (Leave $record) {
                        $record->update(['status' => 'approved']);
                        $user = $record->user;
                        if ($record->type === 'cuti') {
                            $user->increment('cuti', $record->duration);
                        } elseif ($record->type === 'izin') {
                            $user->increment('izin', $record->duration);
                        }
                        Notification::make()
                            ->title('Disetujui!')
                            ->body('Status diubah dan hari telah ditambahkan ke rekap '.$record->type.' Host.')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Leave $record) => $record->status === 'pending')
                    ->requiresConfirmation(),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->action(fn (Leave $record) => $record->update(['status' => 'rejected']))
                    ->visible(fn (Leave $record) => $record->status === 'pending')
                    ->requiresConfirmation(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    ExportBulkAction::make()
                        ->label('Export Terpilih')
                        ->icon('heroicon-o-arrow-down-tray'),
                ]),
            ])
            ->poll('10s')
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListLeaves::route('/'),
            'create' => Pages\CreateLeave::route('/create'),
            'edit' => Pages\EditLeave::route('/{record}/edit'),
        ];
    }
}
