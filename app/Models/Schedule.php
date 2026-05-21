<?php

namespace App\Models;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    public static function booted()
    {
        static::saved(function ($schedule) {
            if ($schedule->date && $schedule->user_id) {
                $dateStr = $schedule->date instanceof \Carbon\Carbon ? $schedule->date->format('Y-m-d') : \Carbon\Carbon::parse($schedule->date)->format('Y-m-d');
                cache()->forget("user_{$schedule->user_id}_schedule_{$dateStr}");
            }

            if ($schedule->isDirty('date') || $schedule->isDirty('user_id')) {
                $oldUserId = $schedule->getOriginal('user_id') ?: $schedule->user_id;
                $oldDate = $schedule->getOriginal('date');
                if ($oldDate) {
                    $oldDateStr = $oldDate instanceof \Carbon\Carbon ? $oldDate->format('Y-m-d') : \Carbon\Carbon::parse($oldDate)->format('Y-m-d');
                    cache()->forget("user_{$oldUserId}_schedule_{$oldDateStr}");
                }
            }
        });

        static::deleted(function ($schedule) {
            if ($schedule->date && $schedule->user_id) {
                $dateStr = $schedule->date instanceof \Carbon\Carbon ? $schedule->date->format('Y-m-d') : \Carbon\Carbon::parse($schedule->date)->format('Y-m-d');
                cache()->forget("user_{$schedule->user_id}_schedule_{$dateStr}");
            }
        });

        static::created(function ($schedule) {
            $dateFormatted = $schedule->date ? $schedule->date->format('d M Y') : '';

            Notification::make()
                ->title('Jadwal Baru Dibuat')
                ->body("Anda memiliki jadwal kerja baru pada **{$dateFormatted}** (Shift: **".ucfirst($schedule->shift).'**).')
                ->info()
                ->sendToDatabase($schedule->user);
        });

        static::updated(function ($schedule) {
            $dateFormatted = $schedule->date ? $schedule->date->format('d M Y') : '';

            Notification::make()
                ->title('Jadwal Kerja Diperbarui')
                ->body("Jadwal kerja Anda pada **{$dateFormatted}** telah diperbarui. Silakan cek detailnya.")
                ->info()
                ->sendToDatabase($schedule->user);
        });
    }

    protected $fillable = [
        'user_id',
        'date',
        'shift',
        'start_time',
        'end_time',
        'note',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
