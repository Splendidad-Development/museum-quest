<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends visitors back to the export password form until they unlock it.
 */
class EnsureExportIsUnlocked
{
    public const SESSION_KEY = 'export.unlocked';

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get(self::SESSION_KEY) !== true) {
            return to_route('export.show');
        }

        return $next($request);
    }
}
