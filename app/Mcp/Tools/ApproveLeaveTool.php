<?php

namespace App\Mcp\Tools;

use App\Models\Leave;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Approves a host leave request by ID.')]
class ApproveLeaveTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'leave_id' => 'required|integer|exists:leaves,id',
        ]);

        $leave = Leave::findOrFail($validated['leave_id']);

        if ($leave->status === 'approved') {
            return Response::text("Leave request #{$leave->id} is already approved.");
        }

        $leave->update([
            'status' => 'approved',
        ]);

        return Response::text("Leave request #{$leave->id} for {$leave->user->name} has been successfully approved.");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'leave_id' => $schema->integer()
                ->description('The ID of the leave request to approve')
                ->required(),
        ];
    }
}
