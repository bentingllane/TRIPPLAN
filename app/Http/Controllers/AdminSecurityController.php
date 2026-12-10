<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttemptBlock;
use App\Notifications\IntrusionAlertNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminSecurityController extends Controller
{
    public function index(Request $request): View
    {
        $focusNotification = null;
        $notificationId = $request->query('notification');

        if (is_string($notificationId) && $notificationId !== '') {
            $focusNotification = $request->user()->notifications()
                ->whereKey($notificationId)
                ->where('type', IntrusionAlertNotification::class)
                ->firstOrFail();
            $focusNotification->markAsRead();
        }

        return view('admin.security.intrusion-alerts', [
            'focusNotification' => $focusNotification,
            'intrusionNotifications' => $request->user()->notifications()
                ->where('type', IntrusionAlertNotification::class)
                ->latest()
                ->paginate(15, ['*'], 'alerts_page'),
            'activeLoginBlocks' => LoginAttemptBlock::query()
                ->whereNull('authorized_at')
                ->where('locked_until', '>', now())
                ->latest()
                ->paginate(15, ['*'], 'blocks_page'),
            'securityLogs' => AuditLog::query()
                ->whereIn('event', ['login_failed', 'intrusion_alert_triggered', 'login_retry_authorized'])
                ->latest('created_at')
                ->paginate(20, ['*'], 'logs_page'),
        ]);
    }

    public function authorizeLoginRetry(Request $request, LoginAttemptBlock $loginAttemptBlock): RedirectResponse
    {
        DB::transaction(function () use ($request, $loginAttemptBlock): void {
            $block = LoginAttemptBlock::query()->lockForUpdate()->findOrFail($loginAttemptBlock->id);
            abort_if($block->authorized_at || $block->locked_until->isPast(), 422, 'This login block is no longer active.');
            $block->forceFill([
                'authorized_at' => now(),
                'authorized_by' => $request->user()->id,
            ])->save();

            AuditLog::create([
                'user_id' => $request->user()->id,
                'event' => 'login_retry_authorized',
                'email' => $block->email,
                'ip_address' => $block->ip_address,
                'user_agent' => $request->userAgent(),
            ]);
        });

        RateLimiter::clear(Str::lower($loginAttemptBlock->email).'|'.$loginAttemptBlock->ip_address);

        return back()->with('status', 'This account is now allowed to attempt sign-in again.');
    }
}
