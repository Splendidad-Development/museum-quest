<?php

use App\Enums\GameSessionStatus;
use App\Models\Chamber;
use App\Models\GameSession;
use App\Models\GameSessionChamber;
use Inertia\Testing\AssertableInertia as Assert;

it('creates a new game session for every start and redirects to the chamber picker', function () {
    $firstResponse = $this->post(route('game-sessions.store'));
    $secondResponse = $this->post(route('game-sessions.store'));

    $sessions = GameSession::orderBy('id')->get();

    expect($sessions)->toHaveCount(2)
        ->and($sessions[0]->uuid)->not->toBe($sessions[1]->uuid)
        ->and($sessions[0]->status)->toBe(GameSessionStatus::InProgress);

    $firstResponse->assertRedirect(route('game-sessions.show', $sessions[0]));
    $secondResponse->assertRedirect(route('game-sessions.show', $sessions[1]));
});

it('renders the chamber picker with progress from this game session only', function () {
    $sarah = Chamber::factory()->create(['slug' => 'sarah', 'position' => 1]);
    $fares = Chamber::factory()->create(['slug' => 'fares', 'position' => 2]);
    $amira = Chamber::factory()->create(['slug' => 'amira', 'position' => 3]);

    $otherPlayersSession = GameSession::factory()->create();
    GameSessionChamber::factory()->for($otherPlayersSession)->for($fares)->completed()->create();

    $gameSession = GameSession::factory()->create();
    GameSessionChamber::factory()->for($gameSession)->for($sarah)->completed()->create();
    GameSessionChamber::factory()->for($gameSession)->for($amira)->create(['sequence' => 2]);

    $this->get(route('game-sessions.show', $gameSession))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('MuseumQuest/ChooseChamber')
            ->where('gameSession.uuid', $gameSession->uuid)
            ->has('chambers', 3)
            ->where('chambers.0.slug', 'sarah')
            ->where('chambers.0.status', 'completed')
            ->where('chambers.0.is_correct', true)
            ->where('chambers.1.slug', 'fares')
            ->where('chambers.1.status', 'not_started')
            ->where('chambers.1.is_correct', null)
            ->where('chambers.2.slug', 'amira')
            ->where('chambers.2.status', 'in_progress')
            ->missing('chambers.0.ceramides_ratio')
            ->missing('chambers.0.correct_regimen_id')
        );
});

it('renders the completion screen once every chamber in the session is finished', function () {
    $sarah = Chamber::factory()->create(['position' => 1]);
    $fares = Chamber::factory()->create(['position' => 2]);

    $gameSession = GameSession::factory()->completed()->create(['correct_care_plans' => 1]);
    GameSessionChamber::factory()->for($gameSession)->for($fares)->completed(isCorrect: false)->create(['sequence' => 1]);
    GameSessionChamber::factory()->for($gameSession)->for($sarah)->completed()->create(['sequence' => 2]);

    $this->get(route('game-sessions.show', $gameSession))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('MuseumQuest/Completion')
            ->where('correctCarePlans', 1)
            ->has('results', 2)
            ->where('results.0.chamber.slug', $sarah->slug)
            ->where('results.0.is_correct', true)
            ->where('results.0.correct_regimen_name', $sarah->correctRegimen->full_name)
            ->where('results.1.chamber.slug', $fares->slug)
            ->where('results.1.is_correct', false)
        );
});

it('marks a chamber with a wrong care plan as incorrect on the chamber picker', function () {
    $chamber = Chamber::factory()->create(['position' => 1]);
    Chamber::factory()->create(['position' => 2]);
    $gameSession = GameSession::factory()->create();
    GameSessionChamber::factory()->for($gameSession)->for($chamber)->completed(isCorrect: false)->create();

    $this->get(route('game-sessions.show', $gameSession))
        ->assertInertia(fn (Assert $page) => $page
            ->where('chambers.0.status', 'completed')
            ->where('chambers.0.is_correct', false)
        );
});

it('returns 404 for an unknown game session', function () {
    $this->get(route('game-sessions.show', 'not-a-real-session'))->assertNotFound();
});
