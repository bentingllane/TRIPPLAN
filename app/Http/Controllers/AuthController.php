<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttemptBlock;
use App\Models\User;
use App\Notifications\AccountApprovalNotification;
use App\Notifications\IntrusionAlertNotification;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegistration(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                Password::min(12)->mixedCase()->numbers()->symbols(),
                'confirmed',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $passwordFingerprint = User::passwordFingerprint($value);

                    if (User::query()->where('password_fingerprint', $passwordFingerprint)->exists()) {
                        $fail('This password is already used by another account. Choose a different password.');

                        return;
                    }

                    foreach (User::query()->whereNull('password_fingerprint')->select('password')->cursor() as $existingUser) {
                        if (Hash::check($value, $existingUser->password)) {
                            $fail('This password is already used by another account. Choose a different password.');

                            return;
                        }
                    }
                },
            ],
        ]);

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->forceFill([
            'password_fingerprint' => User::passwordFingerprint($validated['password']),
            'account_status' => 'pending',
        ]);

        try {
            $user->save();
        } catch (QueryException $exception) {
            if ($exception->getCode() !== '23505' || ! str_contains($exception->getMessage(), 'password_fingerprint')) {
                throw $exception;
            }

            return back()
                ->withErrors(['password' => 'This password is already used by another account. Choose a different password.'])
                ->onlyInput('name', 'email');
        }

        AuditLog::create([
            'user_id' => $user->id,
            'event' => 'registration_pending_approval',
            'email' => $validated['email'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        User::query()->where('role', 'admin')->get()->each(function (User $admin) use ($user): void {
            $admin->notify(new AccountApprovalNotification(
                'account_registration_pending',
                $user->name,
                $user->email,
            ));
        });

        return redirect()
            ->route('login')
            ->with('status', 'Your account request was sent to the Admin. You can log in after it is approved.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['email']).'|'.$request->ip();
        $normalizedEmail = Str::lower($credentials['email']);
        $activeBlock = LoginAttemptBlock::query()
            ->where('email', $normalizedEmail)
            ->whereNull('authorized_at')
            ->where('locked_until', '>', now())
            ->latest('locked_until')
            ->first();

        if ($activeBlock) {
            return back()
                ->withErrors(['email' => 'Sign-in is paused until '.$activeBlock->locked_until->format('M j, Y g:i A').'. Contact the Admin for permission to try again sooner.'])
                ->onlyInput('email');
        }

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()
                ->withErrors(['email' => 'Too many login attempts. Try again in '.RateLimiter::availableIn($throttleKey).' seconds.'])
                ->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            $deletedAccount = User::withTrashed()->where('email', Str::lower($credentials['email']))->first();

            if ($deletedAccount?->trashed() && Hash::check($credentials['password'], $deletedAccount->password)) {
                return back()
                    ->withErrors(['email' => 'This account has been deleted. Contact the Admin to restore it.'])
                    ->onlyInput('email');
            }

            RateLimiter::hit($throttleKey, 60);
            AuditLog::create([
                'event' => 'login_failed',
                'email' => Str::lower($credentials['email']),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $failedAttemptCount = AuditLog::query()
                ->where('event', 'login_failed')
                ->where('email', $normalizedEmail)
                ->where('created_at', '>=', $this->loginFailureWindowStart($normalizedEmail))
                ->count();
            $loginAttemptBlock = $this->blockRepeatedLoginFailures($request, $normalizedEmail);
            $alertSent = $this->alertAdminsOfRepeatedLoginFailures($request, $normalizedEmail);

            if ($loginAttemptBlock && ! $alertSent) {
                $this->notifyAdminsOfLoginBlock($request, $normalizedEmail, $loginAttemptBlock->failed_attempts);
            }

            if ($loginAttemptBlock) {
                return back()
                    ->withErrors(['email' => 'For security, sign-in is paused for one week after repeated failed attempts. Contact the Admin for permission to try again sooner.'])
                    ->with('failed_login_attempts', $failedAttemptCount)
                    ->onlyInput('email');
            }

            $errorMessage = $failedAttemptCount > 1
                ? 'Failed attempt '.$failedAttemptCount.' of 5. '.max(0, 5 - $failedAttemptCount).' attempts remain.'
                : 'These credentials do not match our records.';

            return back()
                ->withErrors(['email' => $errorMessage])
                ->with('failed_login_attempts', $failedAttemptCount)
                ->onlyInput('email');
        }

        if (! $request->user()->isApproved()) {
            $accountStatus = $request->user()->account_status;
            Auth::logout();
            $request->session()->regenerate();

            $message = match ($accountStatus) {
                'rejected' => 'This account request was not approved. Contact the Admin if you think this is a mistake.',
                'deactivated' => 'This account is deactivated. Contact the Admin if you want it reactivated.',
                default => 'This account is waiting for Admin approval. You will be notified when it is approved.',
            };

            return back()->withErrors(['email' => $message])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        AuditLog::create([
            'user_id' => $request->user()->id,
            'event' => 'login_success',
            'email' => $request->user()->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $request->session()->regenerate();

        $destination = match ($request->user()->role) {
            'admin' => route('admin.dashboard'),
            'staff' => route('staff.dashboard'),
            default => route('home'),
        };

        return redirect()->intended($destination);
    }

    public function logout(Request $request): RedirectResponse
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'event' => 'logout',
            'email' => $request->user()->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function blockRepeatedLoginFailures(Request $request, string $email): ?LoginAttemptBlock
    {
        $alertWindowStart = $this->loginFailureWindowStart($email);

        $attempts = AuditLog::query()
            ->where('event', 'login_failed')
            ->where('email', $email)
            ->where('created_at', '>=', $alertWindowStart)
            ->count();

        if ($attempts < 5) {
            return null;
        }

        $activeBlock = LoginAttemptBlock::query()
            ->where('email', $email)
            ->whereNull('authorized_at')
            ->where('locked_until', '>', now())
            ->latest('locked_until')
            ->first();

        if ($activeBlock) {
            return $activeBlock;
        }

        return LoginAttemptBlock::query()->create([
            'email' => $email,
            'ip_address' => $request->ip(),
            'failed_attempts' => $attempts,
            'locked_until' => now()->addWeek(),
        ]);
    }

    private function loginFailureWindowStart(string $email): Carbon
    {
        $windowStart = now()->subMinutes(15);
        $lastSuccessfulLogin = AuditLog::query()
            ->where('event', 'login_success')
            ->where('email', $email)
            ->max('created_at');
        $lastAdminAuthorization = LoginAttemptBlock::query()
            ->where('email', $email)
            ->whereNotNull('authorized_at')
            ->max('authorized_at');

        foreach ([$lastSuccessfulLogin, $lastAdminAuthorization] as $timestamp) {
            if ($timestamp && Carbon::parse($timestamp)->greaterThan($windowStart)) {
                $windowStart = Carbon::parse($timestamp);
            }
        }

        return $windowStart;
    }

    private function alertAdminsOfRepeatedLoginFailures(Request $request, string $email): bool
    {
        $ipAddress = $request->ip();

        if (! $ipAddress) {
            return false;
        }

        $alertWindowStart = now()->subMinutes(15);
        $attempts = AuditLog::query()
            ->where('event', 'login_failed')
            ->where('ip_address', $ipAddress)
            ->where('created_at', '>=', $alertWindowStart)
            ->count();

        if ($attempts < 5) {
            return false;
        }

        $alertAlreadySent = AuditLog::query()
            ->where('event', 'intrusion_alert_triggered')
            ->where('email', $email)
            ->where('ip_address', $ipAddress)
            ->where('created_at', '>=', $alertWindowStart)
            ->exists();

        if ($alertAlreadySent) {
            return false;
        }

        AuditLog::create([
            'event' => 'intrusion_alert_triggered',
            'email' => $email,
            'ip_address' => $ipAddress,
            'user_agent' => $request->userAgent(),
        ]);

        $notification = new IntrusionAlertNotification($email, $ipAddress, $attempts, now()->toIso8601String());
        User::query()->where('role', 'admin')->get()->each(fn (User $admin) => $admin->notify($notification));

        return true;
    }

    private function notifyAdminsOfLoginBlock(Request $request, string $email, int $attempts): void
    {
        $ipAddress = $request->ip();
        AuditLog::create([
            'event' => 'intrusion_alert_triggered',
            'email' => $email,
            'ip_address' => $ipAddress,
            'user_agent' => $request->userAgent(),
        ]);

        $notification = new IntrusionAlertNotification($email, $ipAddress ?? 'IP unavailable', $attempts, now()->toIso8601String());
        User::query()->where('role', 'admin')->get()->each(fn (User $admin) => $admin->notify($notification));
    }
}
