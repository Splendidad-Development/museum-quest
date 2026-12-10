<?php

namespace App\Http\Controllers;

use App\Models\Chamber;
use App\Models\GameSession;
use Illuminate\Http\RedirectResponse;

class ChamberBriefingController extends Controller
{
    /**
     * Move on from "Meet the patient" to the barrier code puzzle.
     */
    public function store(GameSession $gameSession, Chamber $chamber): RedirectResponse
    {
        $gameSession->findSessionChamber($chamber)?->acknowledgeBriefing();

        return to_route('game-sessions.chambers.show', [$gameSession, $chamber]);
    }
}
