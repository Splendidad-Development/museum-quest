<?php

namespace App\Http\Controllers;

use App\Enums\ChamberStep;
use App\Http\Requests\StoreCarePlanRequest;
use App\Models\Chamber;
use App\Models\GameSession;
use App\Models\Regimen;
use Illuminate\Http\RedirectResponse;

class CarePlanController extends Controller
{
    /**
     * Lock in the player's care plan choice for this chamber.
     */
    public function store(StoreCarePlanRequest $request, GameSession $gameSession, Chamber $chamber): RedirectResponse
    {
        $sessionChamber = $gameSession->findSessionChamber($chamber);

        if ($sessionChamber?->isOnStep(ChamberStep::CarePlan)) {
            $sessionChamber->chooseCarePlan(Regimen::findOrFail($request->integer('regimen_id')));
        }

        return to_route('game-sessions.chambers.show', [$gameSession, $chamber]);
    }
}
