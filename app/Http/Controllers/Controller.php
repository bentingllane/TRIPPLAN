<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function recordAuditEvent(Request $request, string $event, string $description): void
    {
        AuditLog::create([
            'user_id' => $request->user()?->id,
            'event' => $event,
            'email' => $request->user()?->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => $description,
        ]);
    }
}
