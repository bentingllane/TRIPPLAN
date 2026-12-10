<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\AccountApprovalNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $roleChoices = ['admin', 'staff', 'user'];
        $roleFilter = $request->query('role', 'all');
        $roleFilter = in_array($roleFilter, $roleChoices, true) ? $roleFilter : 'all';
        $statusChoices = ['all', 'approved', 'pending', 'deactivated', 'rejected', 'deleted'];
        $statusFilter = $request->query('status', 'all');
        $statusFilter = in_array($statusFilter, $statusChoices, true) ? $statusFilter : 'all';

        $users = User::withTrashed()->orderByRaw("CASE account_status WHEN 'pending' THEN 0 WHEN 'deactivated' THEN 1 ELSE 2 END")->orderBy('name');

        if ($roleFilter !== 'all') {
            $users->where('role', $roleFilter);
        }

        if ($statusFilter === 'deleted') {
            $users->onlyTrashed();
        } elseif ($statusFilter !== 'all') {
            $users->whereNull('deleted_at')->where('account_status', $statusFilter);
        }

        return view('admin.users', [
            'users' => $users->paginate(25)->withQueryString(),
            'roleFilter' => $roleFilter,
            'statusFilter' => $statusFilter,
            'userCount' => User::query()->count(),
            'roleCounts' => User::query()
                ->selectRaw('role, count(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),
            'pendingApprovalCount' => User::query()->where('account_status', 'pending')->count(),
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_if($user->trashed(), 404);
        abort_unless($user->isApproved(), 422, 'Approve the account before changing its role.');
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'staff', 'user'])],
        ]);

        abort_if($request->user()->is($user), 422, 'You cannot change your own role.');

        DB::transaction(function () use ($request, $user, $validated): void {
            $currentUser = User::query()->lockForUpdate()->findOrFail($user->id);

            if ($currentUser->role === 'admin' && $validated['role'] !== 'admin') {
                $adminCount = User::query()->where('role', 'admin')->lockForUpdate()->get(['id'])->count();
                abort_if($adminCount <= 1, 422, 'The last administrator cannot be demoted.');
            }

            $currentUser->forceFill(['role' => $validated['role']])->save();

            AuditLog::create([
                'user_id' => $request->user()->id,
                'event' => 'user_role_changed_to_'.$validated['role'],
                'email' => $currentUser->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('status', 'User role updated.');
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'staff', 'user'])],
        ]);
        abort_if($request->user()->is($user), 422, 'You cannot approve your own account.');

        DB::transaction(function () use ($request, $user, $validated): void {
            $account = User::query()->lockForUpdate()->findOrFail($user->id);
            abort_unless(in_array($account->account_status, ['pending', 'rejected'], true), 422, 'This account is not awaiting approval.');
            $account->forceFill(['account_status' => 'approved', 'role' => $validated['role']])->save();
            $account->notify(new AccountApprovalNotification('account_approved', $account->name, $account->email, $account->role));

            AuditLog::create([
                'user_id' => $request->user()->id,
                'event' => 'account_approved_as_'.$account->role,
                'email' => $account->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('status', 'Account approved. The user has been notified.');
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'You cannot reject your own account.');

        DB::transaction(function () use ($request, $user): void {
            $account = User::query()->lockForUpdate()->findOrFail($user->id);
            abort_unless($account->account_status === 'pending', 422, 'This account is no longer awaiting approval.');
            $account->forceFill(['account_status' => 'rejected'])->save();
            $account->notify(new AccountApprovalNotification('account_rejected', $account->name, $account->email));

            AuditLog::create([
                'user_id' => $request->user()->id,
                'event' => 'account_registration_rejected',
                'email' => $account->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('status', 'Account request rejected. The applicant has been notified.');
    }

    public function deactivate(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role !== 'admin' || $request->user()->is($user), 403, 'You cannot deactivate another Admin account.');
        abort_unless($user->account_status === 'approved', 422, 'Only an active account can be deactivated.');
        $this->ensureAnotherAdminRemains($request, $user);
        $user->forceFill(['account_status' => 'deactivated'])->save();
        $this->recordLifecycleEvent($request, $user, 'account_deactivated_by_admin');

        if ($request->user()->is($user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status', 'Your account is deactivated. Contact an Admin if you want it reactivated.');
        }

        return back()->with('status', 'Account deactivated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role !== 'admin' || $request->user()->is($user), 403, 'You cannot delete another Admin account.');
        $this->ensureAnotherAdminRemains($request, $user);
        $this->recordLifecycleEvent($request, $user, 'account_soft_deleted_by_admin');
        $user->delete();

        if ($request->user()->is($user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status', 'Your account is deleted from active use. An Admin can restore its saved data.');
        }

        return back()->with('status', 'Account deleted from active use. Its data remains available for restoration.');
    }

    public function reactivate(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->account_status === 'deactivated' && ! $user->trashed(), 422, 'This account is not deactivated.');
        $user->forceFill(['account_status' => 'approved'])->save();
        $user->notify(new AccountApprovalNotification('account_reactivated', $user->name, $user->email, $user->role));
        $this->recordLifecycleEvent($request, $user, 'account_reactivated_by_admin');

        return back()->with('status', 'Account reactivated. The user has been notified.');
    }

    public function restore(Request $request, string $userId): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($userId);
        abort_unless($user->trashed(), 422, 'This account is not deleted.');
        $user->restore();
        if ($user->account_status === 'deactivated') {
            $user->forceFill(['account_status' => 'approved'])->save();
        }
        $event = $user->isApproved() ? 'account_restored' : 'account_restored_inactive';
        $user->notify(new AccountApprovalNotification($event, $user->name, $user->email, $user->role));
        $this->recordLifecycleEvent($request, $user, 'account_restored_by_admin');

        return back()->with('status', 'Account restored. Its saved trips and account data are available again.');
    }

    private function ensureAnotherAdminRemains(Request $request, User $user): void
    {
        if ($user->role === 'admin' && $request->user()->is($user)) {
            abort_if(User::query()->where('role', 'admin')->where('account_status', 'approved')->count() <= 1, 422, 'The last active Admin cannot be deactivated or deleted.');
        }
    }

    private function recordLifecycleEvent(Request $request, User $user, string $event): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'event' => $event,
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
