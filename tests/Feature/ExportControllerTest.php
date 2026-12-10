<?php

use App\Enums\ChamberStep;
use App\Http\Middleware\EnsureExportIsUnlocked;
use App\Models\Chamber;
use App\Models\GameSession;
use App\Models\GameSessionChamber;
use App\Models\Regimen;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Testing\AssertableInertia as Assert;
use PhpOffice\PhpSpreadsheet\IOFactory;

beforeEach(function () {
    config(['museum-quest.export_password' => 'correct-horse']);
});

describe('show', function () {
    it('renders the password form while the export is locked', function () {
        GameSession::factory()->create();

        $this->get(route('export.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Export')
                ->where('isUnlocked', false)
                ->where('summary', null)
            );
    });

    it('renders the download options and a session summary once unlocked', function () {
        GameSession::factory()->create();
        GameSession::factory()->completed()->create();

        $this->withSession([EnsureExportIsUnlocked::SESSION_KEY => true])
            ->get(route('export.show'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('isUnlocked', true)
                ->where('summary.total_sessions', 2)
                ->where('summary.completed_sessions', 1)
            );
    });
});

describe('unlock', function () {
    it('unlocks the export with the correct password', function () {
        $this->post(route('export.unlock'), ['password' => 'correct-horse'])
            ->assertRedirect(route('export.show'))
            ->assertSessionHas(EnsureExportIsUnlocked::SESSION_KEY, true);
    });

    it('rejects an incorrect password', function () {
        $this->post(route('export.unlock'), ['password' => 'wrong'])
            ->assertSessionHasErrors(['password' => 'Incorrect password.'])
            ->assertSessionMissing(EnsureExportIsUnlocked::SESSION_KEY);
    });

    it('requires a password', function () {
        $this->post(route('export.unlock'), [])
            ->assertSessionHasErrors(['password' => 'Enter the export password.']);
    });

    it('stays locked when no export password is configured', function () {
        config(['museum-quest.export_password' => null]);

        $this->post(route('export.unlock'), ['password' => ''])
            ->assertSessionHasErrors('password');
        $this->post(route('export.unlock'), ['password' => 'anything'])
            ->assertSessionHasErrors(['password' => 'Incorrect password.'])
            ->assertSessionMissing(EnsureExportIsUnlocked::SESSION_KEY);
    });

    it('blocks further attempts after five wrong passwords', function () {
        RateLimiter::clear('export-unlock:127.0.0.1');

        foreach (range(1, 5) as $attempt) {
            $this->post(route('export.unlock'), ['password' => 'wrong']);
        }

        $this->post(route('export.unlock'), ['password' => 'correct-horse'])
            ->assertSessionHasErrors('password')
            ->assertSessionMissing(EnsureExportIsUnlocked::SESSION_KEY);

        expect(session('errors')->first('password'))->toStartWith('Too many attempts.');
    });

    it('locks the export again', function () {
        $this->withSession([EnsureExportIsUnlocked::SESSION_KEY => true])
            ->delete(route('export.lock'))
            ->assertRedirect(route('export.show'))
            ->assertSessionMissing(EnsureExportIsUnlocked::SESSION_KEY);
    });
});

describe('download', function () {
    it('redirects to the password form while the export is locked', function (string $format) {
        $this->get(route('export.download', $format))
            ->assertRedirect(route('export.show'));
    })->with(['xlsx', 'pdf']);

    it('returns 404 for an unsupported format', function () {
        $this->withSession([EnsureExportIsUnlocked::SESSION_KEY => true])
            ->get('/export/download/csv')
            ->assertNotFound();
    });

    it('downloads an Excel workbook with one row per session per chamber', function () {
        $correctRegimen = Regimen::factory()->create(['full_name' => 'QV DermCare Wash + Cream']);
        $chosenRegimen = Regimen::factory()->create(['full_name' => 'QV Flare Up Wash + Cream']);
        $sarah = Chamber::factory()->for($correctRegimen, 'correctRegimen')->create(['position' => 1, 'patient_name' => 'Sarah']);
        $fares = Chamber::factory()->create(['position' => 2, 'patient_name' => 'Fares']);

        $playedSession = GameSession::factory()->create();
        GameSessionChamber::factory()->for($playedSession)->for($sarah)->completed(isCorrect: false)->create([
            'sequence' => 1,
            'barrier_code_attempts' => 3,
            'selected_regimen_id' => $chosenRegimen->id,
        ]);
        GameSessionChamber::factory()->for($playedSession)->for($fares)->onStep(ChamberStep::BarrierCode)->create(['sequence' => 2]);
        $unplayedSession = GameSession::factory()->create();

        $response = $this->withSession([EnsureExportIsUnlocked::SESSION_KEY => true])
            ->get(route('export.download', 'xlsx'))
            ->assertOk()
            ->assertDownload();

        $path = tempnam(sys_get_temp_dir(), 'export').'.xlsx';
        file_put_contents($path, $response->streamedContent());
        $rows = IOFactory::load($path)->getActiveSheet()->toArray(formatData: false);
        unlink($path);

        expect($rows)->toHaveCount(4)
            ->and($rows[0][0])->toBe('Session ID')
            ->and($rows[1][0])->toBe($playedSession->uuid)
            ->and($rows[1][7])->toBe('Sarah')
            ->and($rows[1][9])->toBe(3)
            ->and($rows[1][11])->toBe('QV Flare Up Wash + Cream')
            ->and($rows[1][12])->toBe('QV DermCare Wash + Cream')
            ->and($rows[1][13])->toBe('Incorrect')
            ->and($rows[2][7])->toBe('Fares')
            ->and($rows[2][13])->toBe('In progress (Barrier code)')
            ->and($rows[3][0])->toBe($unplayedSession->uuid)
            ->and($rows[3][6])->toBeNull();
    });

    it('downloads a PDF of the results', function () {
        GameSessionChamber::factory()->completed()->create();

        $response = $this->withSession([EnsureExportIsUnlocked::SESSION_KEY => true])
            ->get(route('export.download', 'pdf'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload();

        expect($response->getContent())->toStartWith('%PDF');
    });
});
