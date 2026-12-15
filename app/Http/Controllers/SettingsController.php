<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\TouristDestination;
use App\Models\User;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $regions = $request->user()->role === 'user' ? TouristDestination::query()
            ->where('is_published', true)
            ->whereNotNull('region_name')
            ->distinct()
            ->orderBy('region_name')
            ->pluck('region_name') : collect();

        $preferences = array_merge([
            'default_region' => 'all',
            'default_experience' => 'all',
            'default_trip_length' => 5,
            'default_travelers' => 4,
            'default_travel_style' => 'adventure',
        ], $request->user()->preferences ?? []);

        return view('settings.index', compact('regions', 'preferences'));
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()->role === 'user', 404);

        $regions = TouristDestination::query()
            ->where('is_published', true)
            ->whereNotNull('region_name')
            ->distinct()
            ->pluck('region_name')
            ->all();

        $validated = $request->validate([
            'default_region' => ['required', 'string', Rule::in(['all', ...$regions])],
            'default_experience' => ['required', 'string', Rule::in(['all', 'food', 'adventure', 'mountain', 'sea', 'hotels', 'spa', 'art', 'history'])],
            'default_trip_length' => ['required', 'integer', 'between:2,14'],
            'default_travelers' => ['required', 'integer', 'between:1,20'],
            'default_travel_style' => ['required', Rule::in(['relaxed', 'adventure', 'culture'])],
        ]);

        $request->user()->forceFill(['preferences' => $validated])->save();
        $this->recordAuditEvent($request, 'trip_preferences_updated', 'Updated trip planning preferences.');

        return redirect()->route('settings.index')->with('settings_status', 'Your trip planning preferences have been saved.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        $verificationRules = filled($user->google_id)
            ? ['account_email' => ['required', 'email', Rule::in([$user->email])]]
            : ['current_password' => ['required', 'current_password']];
        $validated = $request->validate($verificationRules + [
            'password' => [
                'required', 'string', Password::min(12)->mixedCase()->numbers()->symbols(),
                'confirmed', 'different:current_password',
                function (string $attribute, mixed $value, Closure $fail) use ($user): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $fingerprint = User::passwordFingerprint($value);

                    if (User::query()->where('password_fingerprint', $fingerprint)->where('id', '!=', $user->id)->exists()) {
                        $fail('This password is already used by another account. Choose a different password.');

                        return;
                    }

                    foreach (User::query()->whereNull('password_fingerprint')->where('id', '!=', $user->id)->select('password')->cursor() as $existingUser) {
                        if (Hash::check($value, $existingUser->password)) {
                            $fail('This password is already used by another account. Choose a different password.');

                            return;
                        }
                    }
                },
            ],
        ]);

        try {
            $user->forceFill([
                'password' => $validated['password'],
                'password_fingerprint' => User::passwordFingerprint($validated['password']),
            ])->save();
        } catch (QueryException $exception) {
            if ($exception->getCode() !== '23505' || ! str_contains($exception->getMessage(), 'password_fingerprint')) {
                throw $exception;
            }

            return back()->withErrors(['password' => 'This password is already used by another account. Choose a different password.']);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'event' => 'password_changed',
            'email' => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('settings.index')->with('settings_status', 'Your password has been changed.');
    }
}
