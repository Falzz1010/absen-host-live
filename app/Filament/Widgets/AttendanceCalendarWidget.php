<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Leave;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use Illuminate\Database\Eloquent\Model;

class AttendanceCalendarWidget extends FullCalendarWidget
{
    /**
     * Fetch events from database.
     */
    public function fetchEvents(array $fetchInfo): array
    {
        $events = [];

        // 1. Ambil data Absensi
        Attendance::with('user')
            ->whereBetween('date', [$fetchInfo['start'], $fetchInfo['end']])
            ->get()
            ->each(function (Attendance $attendance) use (&$events) {
                $events[] = [
                    'id' => 'att-' . $attendance->id,
                    'title' => "📌 " . $attendance->user->name . " (" . ucfirst($attendance->status) . ")",
                    'start' => $attendance->date->toDateString() . 'T' . $attendance->check_in,
                    'end' => $attendance->date->toDateString() . 'T' . ($attendance->check_out ?? $attendance->check_in),
                    'color' => $attendance->status === 'hadir' ? '#10b981' : '#f43f5e',
                    'url' => route('filament.admin.resources.attendances.edit', $attendance),
                ];
            });

        // 2. Ambil data Izin/Sakit
        Leave::with('user')
            ->whereBetween('start_date', [$fetchInfo['start'], $fetchInfo['end']])
            ->get()
            ->each(function (Leave $leave) use (&$events) {
                $events[] = [
                    'id' => 'leave-' . $leave->id,
                    'title' => ($leave->type === 'sakit' ? "🤒 " : "🏠 ") . $leave->user->name . " (" . ucfirst($leave->type) . ")",
                    'start' => $leave->start_date->toDateString(),
                    'end' => $leave->end_date->toDateString(),
                    'color' => '#f59e0b', // Amber
                    'allDay' => true,
                    'url' => route('filament.admin.resources.leaves.edit', $leave),
                ];
            });

        return $events;
    }

    /**
     * Ukuran widget (Full width)
     */
    protected int | string | array $columnSpan = 'full';
}
