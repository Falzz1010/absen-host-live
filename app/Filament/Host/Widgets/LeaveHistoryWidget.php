<?php

namespace App\Filament\Host\Widgets;

use App\Models\Leave;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\HtmlString;

class LeaveHistoryWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Riwayat Pengajuan Izin/Cuti')
            ->description('Daftar pengajuan yang sudah disetujui atau ditolak')
            ->query(
                Leave::query()
                    ->where('user_id', auth()->id())
                    ->whereIn('status', ['approved', 'rejected'])
                    ->orderBy('updated_at', 'desc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'izin' => 'primary',
                        'cuti' => 'warning',
                        default => 'gray',
                    }),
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
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Durasi')
                    ->suffix(' hari')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }

                        return $state;
                    }),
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
                    }),
                Tables\Columns\ImageColumn::make('attachment')
                    ->label('Lampiran')
                    ->disk('public')
                    ->square()
                    ->size(50)
                    ->defaultImageUrl(url('/images/no-image.png'))
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diproses')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->description(function (Leave $record) {
                        $duration = $record->created_at->diffForHumans($record->updated_at, true);

                        return "({$duration})";
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ])
                    ->default(null),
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
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->color('info')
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
                                            ->content(fn (Leave $record) => new HtmlString(
                                                $record->updated_at->format('d F Y, H:i').' WIB'.
                                                '<br><span class="text-xs text-gray-500 dark:text-gray-400">('.
                                                $record->created_at->diffForHumans($record->updated_at, true).
                                                ' setelah pengajuan)</span>'
                                            )),
                                    ]),
                            ])
                            ->collapsible(),
                    ])
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
            ])
            ->emptyStateHeading('Belum ada riwayat')
            ->emptyStateDescription('Pengajuan izin/cuti yang disetujui atau ditolak akan muncul di sini')
            ->emptyStateIcon('heroicon-o-document-text')
            ->defaultPaginationPageOption(5)
            ->paginated([5, 10, 25])
            ->poll('30s');
    }
}
