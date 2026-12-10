<?php

use App\Enums\ChamberStep;
use App\Models\Chamber;
use App\Models\GameSession;
use App\Models\GameSessionChamber;
use App\Models\Regimen;
use Inertia\Testing\AssertableInertia as Assert;

describe('store', function () {
    it('enters a chamber at the briefing and records the order it was played in', function () {
        $gameSession = GameSession::factory()->create();
        $firstChamber = Chamber::factory()->create();
        $secondChamber = Chamber::factory()->create();

        $this->post(route('game-sessions.chambers.store', [$gameSession, $secondChamber]))
            ->assertRedirect(route('game-sessions.chambers.show', [$gameSession, $secondChamber]));
        $this->post(route('game-sessions.chambers.store', [$gameSession, $firstChamber]));

        $secondChamberProgress = $gameSession->findSessionChamber($secondChamber);

        expect($secondChamberProgress->step)->toBe(ChamberStep::Briefing)
            ->and($secondChamberProgress->getAttribute('sequence'))->toBe(1)
            ->and($gameSession->findSessionChamber($firstChamber)->getAttribute('sequence'))->toBe(2);
    });

    it('resumes a chamber that was already entered without resetting its progress', function () {
        $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::CarePlan)->create();

        $this->post(route('game-sessions.chambers.store', [$sessionChamber->gameSession, $sessionChamber->chamber]))
            ->assertRedirect(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $sessionChamber->chamber]));

        expect(GameSessionChamber::count())->toBe(1)
            ->and($sessionChamber->fresh()->step)->toBe(ChamberStep::CarePlan);
    });

    it('does not let a completed game session enter a chamber', function () {
        $gameSession = GameSession::factory()->completed()->create();
        $chamber = Chamber::factory()->create();

        $this->post(route('game-sessions.chambers.store', [$gameSession, $chamber]))
            ->assertRedirect(route('game-sessions.show', $gameSession));

        expect(GameSessionChamber::count())->toBe(0);
    });
});

describe('show', function () {
    it('redirects to the chamber picker when the chamber has not been entered in this session', function () {
        $chamber = Chamber::factory()->create();
        GameSessionChamber::factory()->for($chamber)->create();
        $gameSession = GameSession::factory()->create();

        $this->get(route('game-sessions.chambers.show', [$gameSession, $chamber]))
            ->assertRedirect(route('game-sessions.show', $gameSession));
    });

    it('renders the screen for the step the player has reached', function (ChamberStep $step, string $component) {
        $sessionChamber = GameSessionChamber::factory()->onStep($step)->create(['sequence' => 2]);

        $this->get(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $sessionChamber->chamber]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component($component)
                ->where('chamber.slug', $sessionChamber->chamber->slug)
                ->where('progress.current', 2)
                ->where('progress.total', 1)
                ->missing('chamber.ceramides_ratio')
                ->missing('chamber.correct_regimen_id')
                ->missing('outcome')
            );
    })->with([
        'briefing' => [ChamberStep::Briefing, 'MuseumQuest/Chamber/Briefing'],
        'barrier code' => [ChamberStep::BarrierCode, 'MuseumQuest/Chamber/BarrierCode'],
        'care plan' => [ChamberStep::CarePlan, 'MuseumQuest/Chamber/CarePlan'],
    ]);

    it('lists every care plan option in order on the care plan step', function () {
        Regimen::factory()->create(['position' => 2, 'slug' => 'second']);
        $sessionChamber = GameSessionChamber::factory()->onStep(ChamberStep::CarePlan)->create();
        $sessionChamber->chamber->correctRegimen->update(['position' => 1]);

        $this->get(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $sessionChamber->chamber]))
            ->assertInertia(fn (Assert $page) => $page
                ->has('regimens', 2)
                ->where('regimens.0.slug', $sessionChamber->chamber->correctRegimen->slug)
                ->where('regimens.1.slug', 'second')
            );
    });

    it('reveals the correct care plan and the player choice on the outcome step', function () {
        $wrongRegimen = Regimen::factory()->create();
        $sessionChamber = GameSessionChamber::factory()
            ->completed(isCorrect: false)
            ->create(['selected_regimen_id' => $wrongRegimen->id]);
        $chamber = $sessionChamber->chamber;

        $this->get(route('game-sessions.chambers.show', [$sessionChamber->gameSession, $chamber]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('MuseumQuest/Chamber/Outcome')
                ->where('outcome.is_correct', false)
                ->where('outcome.selected_regimen.slug', $wrongRegimen->slug)
                ->where('outcome.correct_regimen.slug', $chamber->correctRegimen->slug)
                ->where('outcome.explanation', $chamber->explanation)
                ->where('outcome.key_learning', $chamber->key_learning)
                ->where('isGameFinished', false)
            );
    });
});
