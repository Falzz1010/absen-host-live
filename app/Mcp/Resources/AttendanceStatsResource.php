<?php

namespace App\Mcp\Resources;

use App\Models\Attendance;
use App\Models\User;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Resource;

#[Description('Provides attendance stats for today including registered hosts, present count, and late count.')]
class AttendanceStatsResource extends Resource
{
    /**
     * Handle the resource request.
     */
    public function handle(Request $request): Response
    {
        $totalHost = User::role('host')->count();

        // Optimized query following Eloquent Best Practices
        $todayStats = Attendance::today()
            ->selectRaw("
                count(case when status = 'hadir' then 1 end) as present,
                count(case when status = 'telat' then 1 end) as late
            ")
            ->first();

        $hadirCount = $todayStats->present ?? 0;
        $telatCount = $todayStats->late ?? 0;

        $statsText = "Statistik Absensi Hari Ini:\n".
                     "- Total Host Terdaftar: {$totalHost}\n".
                     "- Hadir Hari Ini: {$hadirCount}\n".
                     "- Terlambat Hari Ini: {$telatCount}";

        return Response::text($statsText);
    }
}
