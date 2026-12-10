<?php

use App\Enums\ChamberStep;
use App\Models\GameSessionChamber;

it('moves the player from the briefing to the barrier code', function () {
    $sessionChamber = GameSessionChamber::factory()->create();

    $this->post(route('game-sessions.chambers.briefing.store', [$sessionChamber->gameSession, $sessionChamber->chamber]))
        ->assertRedirect(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $sessionChamber->chamber]));

    expect($sessionChamber->fresh()->step)->toBe(ChamberStep::BarrierCode);
});

it('does not send a player who is further along back to the barrier code', function () {
    $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::CarePlan)->create();

    $this->post(route('game-sessions.chambers.briefing.store', [$sessionChamber->gameSession, $sessionChamber->chamber]));

    expect($sessionChamber->fresh()->step)->toBe(ChamberStep::CarePlan);
});
