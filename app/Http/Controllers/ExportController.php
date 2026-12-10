<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureExportIsUnlocked;
use App\Models\GameSession;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExportController extends Controller
{
    /**
     * Show the password form, or the download options once unlocked.
     */
    public function show(Request $request): Response
    {
        $isUnlocked = $request->session()->get(EnsureExportIsUnlocked::SESSION_KEY) === true;

        return Inertia::render('Export', [
            'isUnlocked' => $isUnlocked,
            'summary' => $isUnlocked ? [
                'total_sessions' => GameSession::count(),
                'completed_sessions' => GameSession::whereNotNull('completed_at')->count(),
            ] : null,
        ]);
    }
}
