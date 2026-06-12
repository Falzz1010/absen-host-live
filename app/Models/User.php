<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'avatar_url',
        'password',
        'phone',
        'role',
        'birth_date',
        'join_date',
        'cuti',
        'izin',
        'shift',
        'shift_start',
        'shift_end',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'join_date' => 'date',
        ];
    }

    /**
     * Determine if the user can access the given Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->hasRole('admin') || $this->hasRole('Super Admin');
        }

        if ($panel->getId() === 'host') {
            return $this->hasRole('host');
        }

        return true;
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is host.
     */
    public function isHost(): bool
    {
        return $this->hasRole('host');
    }

    /**
     * Get attendance records for the user.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get leave records for the user.
     */
    public function leaves(): HasMany
    {
        return $this->hasMany(Leave::class);
    }

    /**
     * Get schedule records for the user.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Get schedule for a specific date (with caching).
     */
    public function getScheduleForDate($date)
    {
        $dateStr = $date instanceof Carbon ? $date->format('Y-m-d') : $date;
        $cacheKey = "user_{$this->id}_schedule_{$dateStr}";

        return cache()->remember($cacheKey, now()->addDay(), function () use ($dateStr) {
            return $this->schedules()->whereDate('date', $dateStr)->first();
        });
    }

    /**
     * Get today's schedule for the user (with caching).
     */
    public function todaySchedule()
    {
        return $this->getScheduleForDate(today());
    }

    /**
     * Get today's attendance for the user.
     */
    public function todayAttendance(): HasOne
    {
        return $this->hasOne(Attendance::class)->whereDate('date', today());
    }

    /**
     * Scope: only admins.
     */
    public function scopeAdmin($query)
    {
        return $query->role('admin');
    }

    /**
     * Scope: only hosts.
     */
    public function scopeHost($query)
    {
        return $query->role('host');
    }
}
