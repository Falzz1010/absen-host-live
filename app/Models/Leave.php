<?php

namespace App\Models;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Leave extends Model
{
    use HasFactory;

    public static function booted()
    {
        static::created(function ($leave) {
            $admins = User::admin()->get();
            $startDate = $leave->start_date ? $leave->start_date->format('d M Y') : '';

            Notification::make()
                ->title('Pengajuan Izin/Cuti Baru')
                ->body("Host **{$leave->user->name}** mengajukan **".ucfirst($leave->type)."** mulai tanggal **{$startDate}**.")
                ->success()
                ->sendToDatabase($admins);
        });

        static::updated(function ($leave) {
            if ($leave->isDirty('status')) {
                $statusFormatted = match ($leave->status) {
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    default => 'Pending',
                };

                Notification::make()
                    ->title('Status Pengajuan Izin/Cuti')
                    ->body('Pengajuan **'.ucfirst($leave->type).'** Anda untuk tanggal **'.($leave->start_date ? $leave->start_date->format('d M Y') : '')."** telah **{$statusFormatted}**.")
                    ->info()
                    ->sendToDatabase($leave->user);
            }
        });
    }

    protected $fillable = [
        'user_id',
        'type',
        'start_date',
        'end_date',
        'description',
        'attachment',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Get the user that owns the leave.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if leave is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if leave is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Get the duration in days.
     */
    public function getDurationAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Scope: pending leaves.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: approved leaves.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: filter by current year.
     */
    public function scopeThisYear($query)
    {
        return $query->whereYear('start_date', now()->year);
    }
}
