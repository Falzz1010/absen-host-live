<?php

namespace App\Models;

use Carbon\Carbon;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    public static function booted()
    {
        static::created(function ($attendance) {
            $admins = User::admin()->get();
            $checkInTime = $attendance->check_in ? Carbon::parse($attendance->check_in)->format('H:i') : '';

            Notification::make()
                ->title('Check In Host Baru')
                ->body("Host **{$attendance->user->name}** baru saja melakukan **Check In** pada pukul **{$checkInTime}**. Status: **".ucfirst($attendance->status).'**.')
                ->success()
                ->sendToDatabase($admins);
        });

        static::updated(function ($attendance) {
            if ($attendance->isDirty('check_out') && $attendance->check_out && ! $attendance->getOriginal('check_out')) {
                $admins = User::admin()->get();
                $checkOutTime = Carbon::parse($attendance->check_out)->format('H:i');

                Notification::make()
                    ->title('Check Out Host')
                    ->body("Host **{$attendance->user->name}** baru saja melakukan **Check Out** pada pukul **{$checkOutTime}**.")
                    ->info()
                    ->sendToDatabase($admins);
            }
        });
    }

    protected $fillable = [
        'user_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'latitude_in',
        'longitude_in',
        'latitude_out',
        'longitude_out',
        'ip_address',
        'device',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Get the user that owns the attendance.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: filter by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: filter by date range.
     */
    public function scopeDateBetween($query, $start, $end)
    {
        return $query->whereBetween('date', [$start, $end]);
    }

    /**
     * Scope: today's records.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }
}
