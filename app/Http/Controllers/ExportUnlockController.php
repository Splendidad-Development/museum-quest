<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureExportIsUnlocked;
use App\Http\Requests\UnlockExportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class ExportUnlockController extends Controller
{
    private const MAX_ATTEMPTS_PER_MINUTE = 5;

    /**
     * Unlock the export page for this browser session when the password matches.
     */
    public function store(UnlockExportRequest $request): RedirectResponse
    {
        $throttleKey = 'export-unlock:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS_PER_MINUTE)) {
            throw ValidationException::withMessages([
                'password' => 'Too many attempts. Try again in '.RateLimiter::availableIn($throttleKey).' seconds.',
            ]);
        }

        $expectedPassword = (string) config('museum-quest.export_password');

        if ($expectedPassword === '' || ! hash_equals($expectedPassword, $request->string('password')->toString())) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'password' => 'Incorrect password.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put(EnsureExportIsUnlocked::SESSION_KEY, true);

        return to_route('export.show');
    }

    /**
     * Lock the export page again.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(EnsureExportIsUnlocked::SESSION_KEY);

        return to_route('export.show');
    }
}
