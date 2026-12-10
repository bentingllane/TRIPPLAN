<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttemptBlock;
use App\Models\User;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use Throwable;

class PasswordResetController extends Controller
{
    public function requestForm(): View
    {
        return view('auth.forgot-password-demo');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $email = $validated['email'];
        $rateLimitKey = 'password-reset-otp:'.hash('sha256', Str::lower($email).'|'.$request->ip());

        $request->session()->put('password_reset_otp_email', $email);
        $request->session()->forget(['password_reset_token', 'password_reset_verified_email', 'password_reset_verified_at']);

        if (RateLimiter::tooManyAttempts($rateLimitKey, 1)) {
            return back()->withErrors(['email' => 'Please wait one minute before requesting another code.'])->onlyInput('email');
        }

        RateLimiter::hit($rateLimitKey, 60);
        $user = User::query()->where('email', $email)->first();

        if ($user) {
            $email = $user->email;
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => $this->otpFingerprint($code),
                    'attempts' => 0,
                    'created_at' => now(),
                ],
            );

            try {
                Mail::raw(
                    "Your TripPlan password reset code is {$code}. It expires in 10 minutes. If you did not request this code, you can ignore this email.",
                    fn ($message) => $message->to($email)->subject('TripPlan password reset code'),
                );
            } catch (Throwable $exception) {
                DB::table('password_reset_tokens')->where('email', $email)->delete();
                Log::error('Password reset OTP email could not be sent.', ['exception' => $exception::class]);

                return back()->withErrors(['email' => 'The code could not be emailed. Check the app mail settings and try again.'])->onlyInput('email');
            }

            $request->session()->put('password_reset_otp_email', $email);
        }

        $status = app()->environment('local') && config('mail.default') === 'log'
            ? 'Local mail logging is active. Check storage/logs/laravel.log for the OTP; Gmail delivery needs SMTP settings.'
            : 'If an account matches that email, a six-digit code has been sent. It expires in 10 minutes.';

        return redirect()->route('password.otp.form')->with('status', $status);
    }

    public function otpForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('password_reset_otp_email');

        if (! is_string($email)) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-password-otp', ['email' => $email]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate(['code' => ['required', 'digits:6']]);
        $email = $request->session()->get('password_reset_otp_email');

        if (! is_string($email)) {
            return redirect()->route('password.request');
        }

        $resetRecord = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $resetRecord || ! $resetRecord->created_at || Carbon::parse($resetRecord->created_at)->addMinutes(10)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()->withErrors(['code' => 'That code is invalid or expired. Request a new one.']);
        }

        if ($resetRecord->attempts >= 5) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()->withErrors(['code' => 'Too many incorrect codes. Request a new one.']);
        }

        if (! hash_equals($resetRecord->token, $this->otpFingerprint($validated['code']))) {
            DB::table('password_reset_tokens')->where('email', $email)->increment('attempts');

            return back()->withErrors(['code' => 'That code is invalid or expired. Check it and try again.']);
        }

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()->withErrors(['code' => 'That code is invalid or expired. Request a new one.']);
        }

        Password::deleteToken($user);
        $token = Password::createToken($user);
        $request->session()->put([
            'password_reset_token' => $token,
            'password_reset_verified_email' => $email,
            'password_reset_verified_at' => now()->timestamp,
        ]);

        return redirect()->route('password.reset');
    }

    public function resetForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('password_reset_verified_email');
        $token = $request->session()->get('password_reset_token');
        $verifiedAt = $request->session()->get('password_reset_verified_at');

        if (! is_string($email) || ! is_string($token) || ! is_int($verifiedAt) || $verifiedAt < now()->subMinutes(10)->timestamp) {
            $request->session()->forget(['password_reset_token', 'password_reset_verified_email', 'password_reset_verified_at']);

            return redirect()->route('password.request')->withErrors(['email' => 'Your code session expired. Request a new code.']);
        }

        return view('auth.reset-password', compact('email', 'token'));
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => [
                'required', 'string', 'max:128', PasswordRule::min(12)->mixedCase()->numbers()->symbols(),
                'confirmed',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $fingerprint = User::passwordFingerprint($value);

                    if (User::query()->where('password_fingerprint', $fingerprint)->exists()) {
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
        $verifiedAt = $request->session()->get('password_reset_verified_at');

        if (! is_int($verifiedAt) || $verifiedAt < now()->subMinutes(10)->timestamp) {
            $request->session()->forget(['password_reset_token', 'password_reset_verified_email', 'password_reset_verified_at']);

            return redirect()->route('password.request')->withErrors(['email' => 'Your code session expired. Request a new code.']);
        }

        abort_unless(
            hash_equals((string) $request->session()->get('password_reset_token'), $validated['token'])
                && $request->session()->get('password_reset_verified_email') === $validated['email'],
            403,
        );

        try {
            $status = Password::reset($validated, function (User $user, string $password) use ($request): void {
                $user->forceFill([
                    'password' => $password,
                    'password_fingerprint' => User::passwordFingerprint($password),
                    'remember_token' => Str::random(60),
                ])->save();

                $normalizedEmail = Str::lower($user->email);
                LoginAttemptBlock::query()
                    ->where('email', $normalizedEmail)
                    ->whereNull('authorized_at')
                    ->where('locked_until', '>', now())
                    ->update(['authorized_at' => now()]);
                RateLimiter::clear($normalizedEmail.'|'.$request->ip());

                AuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'password_reset_completed',
                    'email' => $normalizedEmail,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                $request->session()->forget([
                    'password_reset_otp_email',
                    'password_reset_token',
                    'password_reset_verified_email',
                    'password_reset_verified_at',
                ]);
            });
        } catch (QueryException $exception) {
            if ($exception->getCode() !== '23505' || ! str_contains($exception->getMessage(), 'password_fingerprint')) {
                throw $exception;
            }

            return back()->withErrors(['password' => 'This password is already used by another account. Choose a different password.']);
        }

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Your password has been reset. You can now log in.');
        }

        return back()->withErrors(['email' => 'This reset session is invalid or expired. Request a new code.']);
    }

    private function otpFingerprint(string $code): string
    {
        return hash_hmac('sha256', $code, (string) config('app.key'));
    }
}
