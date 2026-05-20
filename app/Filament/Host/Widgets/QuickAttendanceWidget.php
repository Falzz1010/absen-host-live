<?php

namespace App\Filament\Host\Widgets;

use App\Models\Attendance;
use Filament\Widgets\Widget;
use Filament\Notifications\Notification;

class QuickAttendanceWidget extends Widget
{
    protected static string $view = 'filament.host.widgets.quick-attendance-widget';
    
    protected static ?int $sort = 1;
    
    protected int | string | array $columnSpan = 'full';

    public function getTodayAttendance()
    {
        return Attendance::where('user_id', auth()->id())
            ->whereDate('date', today())
            ->first();
    }

    public function getTodaySchedule()
    {
        return auth()->user()->schedules()
            ->whereDate('date', today())
            ->first();
    }

    public function checkIn()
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
        $schedule = auth()->user()->schedules()->whereDate('date', today())->first();
        
        if (!$schedule) {
            Notification::make()
                ->title('Tidak Ada Jadwal!')
                ->body('Anda tidak memiliki jadwal kerja hari ini. Silakan hubungi admin.')
                ->danger()
                ->send();
            return;
        }
        
        $checkInTime = now();
        $status = 'hadir';
        
        // Cek apakah telat berdasarkan jadwal
        if ($schedule->start_time) {
            $scheduledTime = \Carbon\Carbon::parse($schedule->start_time);
            $actualTime = \Carbon\Carbon::parse($checkInTime);
            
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
        ]);

        Notification::make()
            ->title('Check In Berhasil!')
            ->body('Selamat bekerja! Status: ' . ucfirst($status))
            ->success()
            ->send();
            
        $this->dispatch('attendance-updated');
    }

    public function checkOut()
    {
        $today = $this->getTodayAttendance();
        
        if (!$today) {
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

        $today->update([
            'check_out' => now(),
        ]);

        Notification::make()
            ->title('Check Out Berhasil!')
            ->body('Terima kasih atas kerja keras Anda hari ini!')
            ->success()
            ->send();
            
        $this->dispatch('attendance-updated');
    }
}
