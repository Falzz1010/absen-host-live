<?php

namespace App\Mcp\Servers;

use App\Mcp\Resources\AttendanceStatsResource;
use App\Mcp\Tools\ApproveLeaveTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Attendance Assistant')]
#[Version('0.0.1')]
#[Instructions('Instructions describing how to use the server and its features.')]
class AttendanceAssistant extends Server
{
    protected array $tools = [
        ApproveLeaveTool::class,
    ];

    protected array $resources = [
        AttendanceStatsResource::class,
    ];

    protected array $prompts = [
        //
    ];
}
