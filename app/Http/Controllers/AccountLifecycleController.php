<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AccountLifecycleController extends Controller
{
    public function deactivate(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->verifyAccountOwner($request, $user);
        $this->ensureAnotherAdminRemains($user);
        abort_unless($user->account_status === 'approved', 422, 'Only an active account can be deactivated.');

        $user->forceFill(['account_status' => 'deactivated'])->save();
        $this->recordAccountEvent($request, $user, 'account_deactivated_by_owner');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Your account is deactivated. Contact an Admin if you want it reactivated.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->verifyAccountOwner($request, $user);
        $this->ensureAnotherAdminRemains($user);
        $this->recordAccountEvent($request, $user, 'account_soft_deleted_by_owner');
        $user->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Your account is deleted. Its data is retained and an Admin can restore it later.');
    }

    private function ensureAnotherAdminRemains(User $user): void
    {
        if ($user->role === 'admin') {
            abort_if(User::query()->where('role', 'admin')->where('account_status', 'approved')->count() <= 1, 422, 'The last active Admin account cannot be deactivated or deleted.');
        }
    }

    private function verifyAccountOwner(Request $request, User $user): void
    {
        $field = filled($user->google_id) ? 'account_email' : 'password';
        $rule = filled($user->google_id) ? ['required', 'email', Rule::in([$user->email])] : ['required', 'current_password'];
        $request->validate([$field => $rule]);
    }

    private function recordAccountEvent(Request $request, User $user, string $event): void
    {
        AuditLog::create([
            'user_id' => $user->id,
            'event' => $event,
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
