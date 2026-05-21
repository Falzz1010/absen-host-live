<?php

use App\Mcp\Servers\AttendanceAssistant;
use Laravel\Mcp\Facades\Mcp;

// Local access (e.g., CLI, local AI tools)
Mcp::local('attendance', AttendanceAssistant::class);

// Web access (e.g., remote AI integrations)
Mcp::web('/mcp/attendance', AttendanceAssistant::class);
