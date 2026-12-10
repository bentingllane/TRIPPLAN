<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\AccountApprovalNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! filled(config('services.google.client_id')) || ! filled(config('services.google.client_secret')) || ! filled(config('services.google.redirect'))) {
            return redirect()->route('login')->withErrors([
                'google' => 'Google sign-in is not configured yet. Add the Google OAuth credentials to the application environment.',
            ]);
        }

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Google sign-in was cancelled. Please try again.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('login')->withErrors([
                'google' => 'Google could not sign you in. Check the OAuth setup and try again.',
            ]);
        }

        $googleId = (string) $googleUser->getId();
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $emailIsVerified = filter_var($googleUser->user['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($googleId === '' || $email === '' || ! $emailIsVerified) {
            return redirect()->route('login')->withErrors([
                'google' => 'Google did not return a verified email address for this account.',
            ]);
        }

        $user = User::withTrashed()->where('google_id', $googleId)->first();
        $isNewUser = false;

        if ($user?->trashed()) {
            return redirect()->route('login')->withErrors(['google' => 'This account was deleted. Contact the Admin to restore it.']);
        }

        if (! $user) {
            $user = User::withTrashed()->where('email', $email)->first();

            if ($user?->trashed()) {
                return redirect()->route('login')->withErrors(['google' => 'This account was deleted. Contact the Admin to restore it.']);
            }

            if ($user && $user->google_id && ! hash_equals((string) $user->google_id, $googleId)) {
                return redirect()->route('login')->withErrors([
                    'google' => 'This email is already connected to a different Google account.',
                ]);
            }

            if (! $user) {
                $generatedPassword = Str::random(64);
                $user = new User([
                    'name' => $googleUser->getName() ?: Str::before($email, '@'),
                    'email' => $email,
                    'password' => $generatedPassword,
                ]);
                $user->forceFill([
                    'password_fingerprint' => User::passwordFingerprint($generatedPassword),
                    'account_status' => 'pending',
                ]);
                $user->save();
                $isNewUser = true;
            }

            $user->forceFill([
                'google_id' => $googleId,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        if (! $user->isApproved()) {
            if ($isNewUser) {
                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'registration_pending_approval',
                    'email' => $user->email,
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
            }

            $message = match ($user->account_status) {
                'deactivated' => 'This account is deactivated. Contact the Admin if you want it reactivated.',
                'rejected' => 'This account request was not approved. Contact the Admin if you think this is a mistake.',
                default => 'Your account is waiting for Admin approval. You will be notified after a decision.',
            };

            return redirect()->route('login')->with('status', $message);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        AuditLog::create([
            'user_id' => $user->id,
            'event' => $isNewUser ? 'registration' : 'login_success',
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $destination = match ($user->role) {
            'admin' => route('admin.dashboard'),
            'staff' => route('staff.dashboard'),
            default => route('home'),
        };

        return redirect()->intended($destination);
    }
}
