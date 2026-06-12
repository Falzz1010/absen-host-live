<?php

namespace App\Filament\Host\Resources;

use App\Filament\Host\Resources\LeaveHistoryResource\Pages;
use App\Models\Leave;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class LeaveHistoryResource extends Resource
{
    protected static ?string $model = Leave::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationLabel = 'Riwayat Izin & Cuti';

    protected static ?string $modelLabel = 'Riwayat';

    protected static ?string $pluralModelLabel = 'Riwayat Izin & Cuti';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationGroup = null;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canViewAny(): bool
    {
        return true;
    }

    // Only show processed leave records (approved/rejected)
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id())
            ->whereIn('status', ['approved', 'rejected']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'izin' => 'primary',
                        'cuti' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Tanggal')
                    ->formatStateUsing(function (Leave $record) {
                        $start = $record->start_date->format('d M Y');
                        $end = $record->end_date->format('d M Y');
                        if ($start === $end) {
                            return $start;
                        }

                        return "{$start} - {$end}";
                    })
                    ->description(fn (Leave $record): string => $record->duration.' hari')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(40)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 40) {
                            return null;
                        }

                        return $state;
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'approved' => 'heroicon-o-check-circle',
                        'rejected' => 'heroicon-o-x-circle',
                        default => 'heroicon-o-clock',
                    })
                    ->sortable(),
                Tables\Columns\ImageColumn::make('attachment')
                    ->label('Lampiran')
                    ->disk('public')
                    ->square()
                    ->size(50)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diproses')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->description(function (Leave $record) {
                        $duration = $record->created_at->diffForHumans($record->updated_at, true);

                        return "({$duration})";
                    })
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
                Tables\Filters\SelectFilter::make('type')
                    ->label('Jenis')
                    ->options([
                        'izin' => 'Izin',
                        'cuti' => 'Cuti',
                    ]),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators['from'] = 'Dari: '.Carbon::parse($data['from'])->format('d M Y');
                        }
                        if ($data['until'] ?? null) {
                            $indicators['until'] = 'Sampai: '.Carbon::parse($data['until'])->format('d M Y');
                        }

                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Lihat Detail')
                    ->modalHeading(fn (Leave $record) => 'Detail '.ucfirst($record->type))
                    ->modalWidth('2xl')
                    ->form([
                        Section::make('Informasi Pengajuan')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Placeholder::make('type')
                                            ->label('Jenis')
                                            ->content(fn (Leave $record) => ucfirst($record->type)),
                                        Placeholder::make('status')
                                            ->label('Status')
                                            ->content(fn (Leave $record) => match ($record->status) {
                                                'approved' => '✅ Disetujui',
                                                'rejected' => '❌ Ditolak',
                                                default => '⏳ Pending',
                                            }),
                                    ]),
                                Grid::make(2)
                                    ->schema([
                                        Placeholder::make('start_date')
                                            ->label('Tanggal Mulai')
                                            ->content(fn (Leave $record) => $record->start_date->format('d F Y')),
                                        Placeholder::make('end_date')
                                            ->label('Tanggal Selesai')
                                            ->content(fn (Leave $record) => $record->end_date->format('d F Y')),
                                    ]),
                                Placeholder::make('duration')
                                    ->label('Durasi')
                                    ->content(fn (Leave $record) => $record->duration.' hari'),
                                Placeholder::make('description')
                                    ->label('Keterangan')
                                    ->content(fn (Leave $record) => $record->description),
                                Placeholder::make('attachment')
                                    ->label('Lampiran')
                                    ->content(function (Leave $record) {
                                        if (! $record->attachment) {
                                            return 'Tidak ada lampiran';
                                        }
                                        $url = \Storage::disk('public')->url($record->attachment);

                                        return new HtmlString(
                                            '<a href="'.$url.'" target="_blank" class="block">
                                                <img src="'.$url.'" alt="Lampiran" class="rounded-lg border border-gray-200 dark:border-gray-700 max-w-full max-h-96 object-contain hover:opacity-90 transition" />
                                            </a>
                                            <a href="'.$url.'" target="_blank" class="mt-2 inline-flex items-center text-sm text-primary-600 hover:text-primary-800 dark:text-primary-400">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                                Buka gambar di tab baru
                                            </a>'
                                        );
                                    })
                                    ->visible(fn (Leave $record) => $record->attachment !== null),
                            ]),
                        Section::make('Riwayat Waktu')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Placeholder::make('created_at')
                                            ->label('Diajukan Pada')
                                            ->content(fn (Leave $record) => $record->created_at->format('d F Y, H:i').' WIB'),
                                        Placeholder::make('updated_at')
                                            ->label('Diproses Pada')
                                            ->content(function (Leave $record) {
                                                $duration = $record->created_at->diffForHumans($record->updated_at, true);

                                                return $record->updated_at->format('d F Y, H:i').' WIB'.
                                                       '<br><span class="text-xs text-gray-500">('.$duration.' setelah pengajuan)</span>';
                                            })
                                            ->content(fn (Leave $record) => new HtmlString(
                                                $record->updated_at->format('d F Y, H:i').' WIB'.
                                                '<br><span class="text-xs text-gray-500 dark:text-gray-400">('.
                                                $record->created_at->diffForHumans($record->updated_at, true).
                                                ' setelah pengajuan)</span>'
                                            )),
                                    ]),
                            ])
                            ->collapsible(),
                    ]),
            ])
            ->bulkActions([])
            ->emptyStateHeading('Belum ada riwayat')
            ->emptyStateDescription('Pengajuan izin/cuti yang disetujui atau ditolak akan muncul di sini')
            ->emptyStateIcon('heroicon-o-document-text')
            ->defaultSort('updated_at', 'desc')
            ->poll('30s');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeaveHistories::route('/'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getEloquentQuery()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }
}
