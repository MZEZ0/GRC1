<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditLogger
{
    public function log(string $action, string $module, $details = null): void
    {
        try {
            $formattedDetails = match (true) {
                is_array($details) => $details,
                is_null($details) => null,
                default => ['message' => (string) $details],
            };

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => $module,
                'details' => $formattedDetails,
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Failed to write audit log entry.', [
                'exception' => $exception->getMessage(),
                'action' => $action,
                'module' => $module,
            ]);
        }
    }
}
