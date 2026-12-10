<?php

namespace App\Http\Controllers;

use App\Enums\ChamberStep;
use App\Http\Requests\StoreBarrierCodeAttemptRequest;
use App\Models\Chamber;
use App\Models\GameSession;
use Illuminate\Http\RedirectResponse;

class BarrierCodeAttemptController extends Controller
{
    /**
     * Check the lipid ratio the player entered for the chamber's barrier code.
     */
    public function store(StoreBarrierCodeAttemptRequest $request, GameSession $gameSession, Chamber $chamber): RedirectResponse
    {
        $sessionChamber = $gameSession->findSessionChamber($chamber);

        if ($sessionChamber?->isOnStep(ChamberStep::BarrierCode)) {
            $isUnlocked = $sessionChamber->attemptBarrierCode(
                $request->integer('ceramides'),
                $request->integer('cholesterol'),
                $request->integer('free_fatty_acid'),
            );

            if (! $isUnlocked) {
                return back()->withErrors([
                    'ratio' => 'That ratio does not unlock the barrier. Try again.',
                ]);
            }
        }

        return to_route('game-sessions.chambers.show', [$gameSession, $chamber]);
    }
}
