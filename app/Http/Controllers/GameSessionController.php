<?php

namespace App\Http\Controllers;

use App\Enums\ChamberStep;
use App\Http\Resources\ChamberResource;
use App\Models\Chamber;
use App\Models\GameSession;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class GameSessionController extends Controller
{
    /**
     * Start a brand new, independent play-through.
     */
    public function store(): RedirectResponse
    {
        $gameSession = GameSession::create();

        return to_route('game-sessions.show', $gameSession);
    }

    /**
     * Show the chamber picker, or the completion screen once every chamber is done.
     */
    public function show(GameSession $gameSession): Response
    {
        $sessionChambers = $gameSession->sessionChambers()
            ->with('chamber.correctRegimen')
            ->get()
            ->keyBy('chamber_id');

        if ($gameSession->isCompleted()) {
            return Inertia::render('MuseumQuest/Completion', [
                'correctCarePlans' => $gameSession->correct_care_plans,
                'results' => $sessionChambers
                    ->sortBy('chamber.position')
                    ->values()
                    ->map(fn ($sessionChamber) => [
                        'chamber' => ChamberResource::make($sessionChamber->chamber)->resolve(),
                        'correct_regimen_name' => $sessionChamber->chamber->correctRegimen->full_name,
                        'is_correct' => (bool) $sessionChamber->is_correct,
                    ]),
            ]);
        }

        return Inertia::render('MuseumQuest/ChooseChamber', [
            'gameSession' => ['uuid' => $gameSession->uuid],
            'chambers' => Chamber::query()
                ->orderBy('position')
                ->get()
                ->map(fn (Chamber $chamber) => [
                    ...ChamberResource::make($chamber)->resolve(),
                    'status' => match ($sessionChambers->get($chamber->id)?->step) {
                        null => 'not_started',
                        ChamberStep::Completed => 'completed',
                        default => 'in_progress',
                    },
                    'is_correct' => $sessionChambers->get($chamber->id)?->is_correct,
                ]),
        ]);
    }
}
