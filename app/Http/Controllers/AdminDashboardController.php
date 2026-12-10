<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttemptBlock;
use App\Models\SupportRequest;
use App\Models\TouristDestination;
use App\Models\Trip;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $intrusionAlerts = AuditLog::query()
            ->where('event', 'login_failed')
            ->whereNotNull('ip_address')
            ->where('ip_address', '!=', '')
            ->where('created_at', '>=', now()->subMinutes(15))
            ->select('ip_address')
            ->selectRaw('COUNT(*) as attempts')
            ->selectRaw('MAX(created_at) as last_attempt')
            ->groupBy('ip_address')
            ->havingRaw('COUNT(*) >= ?', [5])
            ->orderByDesc('attempts')
            ->get();
        $activeLoginBlocks = LoginAttemptBlock::query()
            ->whereNull('authorized_at')
            ->where('locked_until', '>', now())
            ->orderByDesc('created_at')
            ->get();

        return view('admin.dashboard', [
            'userCount' => User::query()->count(),
            'roleCounts' => User::query()->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
            'destinationCount' => TouristDestination::query()->count(),
            'publishedDestinationCount' => TouristDestination::query()->where('is_published', true)->count(),
            'tripCount' => Trip::query()->count(),
            'publicTripCount' => Trip::query()->where('is_public', true)->count(),
            'openSupportCount' => SupportRequest::query()->where('status', 'open')->count(),
            'pendingApprovalCount' => User::query()->where('account_status', 'pending')->count(),
            'recentLogs' => AuditLog::query()->latest('created_at')->limit(6)->get(),
            'intrusionAlerts' => $intrusionAlerts,
            'activeLoginBlocks' => $activeLoginBlocks,
            'hasSecurityAlerts' => $intrusionAlerts->isNotEmpty() || $activeLoginBlocks->isNotEmpty(),
        ]);
    }
}
