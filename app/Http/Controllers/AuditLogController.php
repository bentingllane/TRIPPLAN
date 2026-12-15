<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $auditLogs = AuditLog::query()->with('user')->latest('created_at');

        if (! $user->isAdmin()) {
            $auditLogs->where('user_id', $user->id);
        }

        return view('admin.audit-logs', [
            'auditLogs' => $auditLogs->paginate(50),
            'isAdmin' => $user->isAdmin(),
        ]);
    }
}
