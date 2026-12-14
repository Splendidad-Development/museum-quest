<?php

namespace App\Http\Controllers;

use App\Enums\ChamberStep;
use App\Http\Resources\ChamberResource;
use App\Http\Resources\RegimenResource;
use App\Models\Chamber;
use App\Models\GameSession;
use App\Models\Regimen;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class GameChamberController extends Controller
{
    /**
     * Enter (or resume) a chamber within the game session.
     */
    public function store(GameSession $gameSession, Chamber $chamber): RedirectResponse
    {
        if ($gameSession->isCompleted()) {
            return to_route('game-sessions.show', $gameSession);
        }

        $gameSession->enterChamber($chamber);

        return to_route('game-sessions.chambers.show', [$gameSession, $chamber]);
    }

    /**
     * Render the screen for whichever step the player has reached in this chamber.
     */
    public function show(GameSession $gameSession, Chamber $chamber): Response|RedirectResponse
    {
        $sessionChamber = $gameSession->findSessionChamber($chamber);

        if ($sessionChamber === null) {
            return to_route('game-sessions.show', $gameSession);
        }

        if ($sessionChamber->isOnStep(ChamberStep::BarrierCode) && $chamber->skipsBarrierCode()) {
            $sessionChamber->update(['step' => ChamberStep::CarePlan]);
        }

        $sharedProps = [
            'gameSession' => ['uuid' => $gameSession->uuid],
            'chamber' => ChamberResource::make($chamber)->resolve(),
            'progress' => [
                'current' => $sessionChamber->sequence,
                'total' => Chamber::count(),
            ],
        ];

        return match ($sessionChamber->step) {
            ChamberStep::Briefing => Inertia::render('MuseumQuest/Chamber/Briefing', $sharedProps),
            ChamberStep::BarrierCode => Inertia::render('MuseumQuest/Chamber/BarrierCode', [
                ...$sharedProps,
                'attempts' => $sessionChamber->barrier_code_attempts,
            ]),
            ChamberStep::CarePlan => Inertia::render('MuseumQuest/Chamber/CarePlan', [
                ...$sharedProps,
                'regimens' => RegimenResource::collection(Regimen::orderBy('position')->get())->resolve(),
            ]),
            ChamberStep::Completed => Inertia::render('MuseumQuest/Chamber/Outcome', [
                ...$sharedProps,
                'outcome' => [
                    'is_correct' => (bool) $sessionChamber->is_correct,
                    'selected_regimen' => RegimenResource::make($sessionChamber->selectedRegimen)->resolve(),
                    'correct_regimen' => RegimenResource::make($chamber->correctRegimen)->resolve(),
                    'explanation' => $chamber->explanation,
                    'key_learning' => $chamber->key_learning,
                ],
                'isGameFinished' => $gameSession->isCompleted(),
            ]),
        };
    }
}
