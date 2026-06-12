<?php

namespace App\Filament\Host\Widgets;

use App\Models\Attendance;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;

class QuickAttendanceWidget extends Widget
{
    protected static string $view = 'filament.host.widgets.quick-attendance-widget';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public function getTodayAttendance()
    {
        return Attendance::where('user_id', auth()->id())
            ->whereDate('date', today())
            ->first();
    }

    public function getTodaySchedule()
    {
        return auth()->user()->todaySchedule();
    }

    /**
     * Check if current time is within the allowed check-in window.
     * Allowed: 30 minutes before start_time until end_time.
     */
    public function isWithinCheckInWindow(): bool
    {
        $schedule = $this->getTodaySchedule();

        if (! $schedule || ! $schedule->start_time || ! $schedule->end_time) {
            return true; // If no time set, allow (fallback)
        }

        $now = Carbon::now();
        $earliest = Carbon::parse($schedule->start_time)->subMinutes(30);
        $latest = Carbon::parse($schedule->end_time);

        return $now->between($earliest, $latest);
    }

    /**
     * Get a human-readable message about the check-in time window.
     */
    public function getTimeWindowMessage(): ?string
    {
        $schedule = $this->getTodaySchedule();

        if (! $schedule || ! $schedule->start_time || ! $schedule->end_time) {
            return null;
        }

        $now = Carbon::now();
        $earliest = Carbon::parse($schedule->start_time)->subMinutes(30);
        $latest = Carbon::parse($schedule->end_time);

        if ($now->lt($earliest)) {
            return 'Check-in belum dibuka. Anda bisa check-in mulai pukul '.$earliest->format('H:i').' (30 menit sebelum shift).';
        }

        if ($now->gt($latest)) {
            return 'Waktu check-in sudah berakhir. Batas check-in adalah pukul '.$latest->format('H:i').'. Hubungi admin jika perlu.';
        }

        return null;
    }

    public function checkIn($latitude = null, $longitude = null)
    {
        $today = $this->getTodayAttendance();

        if ($today) {
            Notification::make()
                ->title('Sudah Check In!')
                ->body('Anda sudah melakukan check in hari ini.')
                ->warning()
                ->send();

            return;
        }

        // Cek jadwal hari ini - WAJIB ADA!
        $schedule = $this->getTodaySchedule();

        if (! $schedule) {
            Notification::make()
                ->title('Tidak Ada Jadwal!')
                ->body('Anda tidak memiliki jadwal kerja hari ini. Silakan hubungi admin.')
                ->danger()
                ->send();

            return;
        }

        // VALIDASI JAM CHECK-IN - hanya bisa 30 menit sebelum shift sampai end_time
        if (! $this->isWithinCheckInWindow()) {
            Notification::make()
                ->title('Di Luar Waktu Absensi!')
                ->body($this->getTimeWindowMessage())
                ->danger()
                ->send();

            return;
        }

        // VALIDASI GPS KETAT - ANTI CURANG!
        if (is_null($latitude) || is_null($longitude) || $latitude === 0 || $longitude === 0) {
            Notification::make()
                ->title('Absensi Gagal!')
                ->body('Lokasi GPS tidak terdeteksi. Silakan izinkan akses lokasi (GPS) di browser Anda untuk melakukan absensi.')
                ->danger()
                ->send();

            return;
        }

        $checkInTime = now();
        $status = 'hadir';

        // Cek apakah telat berdasarkan jadwal
        if ($schedule->start_time) {
            $scheduledTime = Carbon::parse($schedule->start_time);
            $actualTime = Carbon::parse($checkInTime);

            // Toleransi 15 menit
            if ($actualTime->diffInMinutes($scheduledTime, false) < -15) {
                $status = 'telat';
            }
        }

        Attendance::create([
            'user_id' => auth()->id(),
            'date' => today(),
            'check_in' => $checkInTime,
            'status' => $status,
            'latitude_in' => $latitude,
            'longitude_in' => $longitude,
            'ip_address' => request()->ip(),
            'device' => request()->userAgent(),
        ]);

        Notification::make()
            ->title('Check In Berhasil!')
            ->body('Selamat bekerja! Status: '.ucfirst($status))
            ->success()
            ->send();

        $this->dispatch('attendance-updated');
    }

    public function checkOut($latitude = null, $longitude = null)
    {
        $today = $this->getTodayAttendance();

        if (! $today) {
            Notification::make()
                ->title('Belum Check In!')
                ->body('Anda belum melakukan check in hari ini.')
                ->warning()
                ->send();

            return;
        }

        if ($today->check_out) {
            Notification::make()
                ->title('Sudah Check Out!')
                ->body('Anda sudah melakukan check out hari ini.')
                ->warning()
                ->send();

            return;
        }

        // VALIDASI GPS KETAT - ANTI CURANG!
        if (is_null($latitude) || is_null($longitude) || $latitude === 0 || $longitude === 0) {
            Notification::make()
                ->title('Absensi Gagal!')
                ->body('Lokasi GPS tidak terdeteksi. Silakan izinkan akses lokasi (GPS) di browser Anda untuk melakukan absensi.')
                ->danger()
                ->send();

            return;
        }

        $today->update([
            'check_out' => now(),
            'latitude_out' => $latitude,
            'longitude_out' => $longitude,
            'ip_address' => request()->ip(),
            'device' => request()->userAgent(),
        ]);

        Notification::make()
            ->title('Check Out Berhasil!')
            ->body('Terima kasih atas kerja keras Anda hari ini!')
            ->success()
            ->send();

        $this->dispatch('attendance-updated');
    }
}
