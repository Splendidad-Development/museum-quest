<?php

namespace App\Exports;

use App\Enums\ChamberStep;
use App\Models\GameSession;
use App\Models\GameSessionChamber;
use Carbon\CarbonInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Response;
use Illuminate\Support\LazyCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Game results with one row per game session per chamber played. A session
 * that never entered a chamber still gets one row so every play-through is counted.
 */
class GameResultsExport
{
    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return [
            'Session ID',
            'Session status',
            'Started at',
            'Finished at',
            'Correct care plans',
            'Play order',
            'Chamber',
            'Patient',
            'Condition',
            'Barrier code attempts',
            'Barrier code unlocked at',
            'Care plan chosen',
            'Correct care plan',
            'Result',
            'Chamber finished at',
        ];
    }

    /**
     * @return LazyCollection<int, list<string|int|null>>
     */
    public function rows(): LazyCollection
    {
        return GameSession::query()
            ->with([
                'sessionChambers' => fn ($query) => $query->orderBy('sequence'),
                'sessionChambers.chamber.correctRegimen',
                'sessionChambers.selectedRegimen',
            ])
            ->orderBy('id')
            ->lazy(200)
            ->flatMap(function (GameSession $gameSession) {
                if ($gameSession->sessionChambers->isEmpty()) {
                    return [$this->row($gameSession, null)];
                }

                return $gameSession->sessionChambers
                    ->map(fn (GameSessionChamber $sessionChamber) => $this->row($gameSession, $sessionChamber))
                    ->all();
            });
    }

    public function downloadXlsx(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet()->setTitle('Game results');

        $sheet->fromArray($this->headings(), null, 'A1');

        $rowNumber = 2;
        foreach ($this->rows() as $row) {
            $sheet->fromArray($row, null, 'A'.$rowNumber, true);
            $rowNumber++;
        }

        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:{$lastColumn}".max(1, $rowNumber - 1));

        foreach ($sheet->getColumnIterator() as $column) {
            $sheet->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }

        return response()->streamDownload(
            function () use ($spreadsheet) {
                (new Xlsx($spreadsheet))->save('php://output');
            },
            $this->fileName('xlsx'),
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }

    public function downloadPdf(): Response
    {
        $dompdf = new Dompdf(new Options(['isRemoteEnabled' => false]));
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->loadHtml(view('exports.game-results', [
            'headings' => $this->headings(),
            'rows' => $this->rows(),
            'generatedAt' => $this->formatDate(now()),
            'totalSessions' => GameSession::count(),
            'completedSessions' => GameSession::whereNotNull('completed_at')->count(),
        ])->render());
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$this->fileName('pdf').'"',
        ]);
    }

    /**
     * @return list<string|int|null>
     */
    private function row(GameSession $gameSession, ?GameSessionChamber $sessionChamber): array
    {
        $sessionColumns = [
            $gameSession->uuid,
            $gameSession->status->label(),
            $this->formatDate($gameSession->created_at),
            $this->formatDate($gameSession->completed_at),
            $gameSession->sessionChambers->where('is_correct', true)->count(),
        ];

        if ($sessionChamber === null) {
            return [...$sessionColumns, ...array_fill(0, 10, null)];
        }

        return [
            ...$sessionColumns,
            $sessionChamber->sequence,
            $sessionChamber->chamber->position,
            $sessionChamber->chamber->patient_name,
            $sessionChamber->chamber->condition_title,
            $sessionChamber->barrier_code_attempts,
            $this->formatDate($sessionChamber->barrier_code_unlocked_at),
            $sessionChamber->selectedRegimen?->full_name,
            $sessionChamber->chamber->correctRegimen->full_name,
            $this->result($sessionChamber),
            $this->formatDate($sessionChamber->completed_at),
        ];
    }

    private function result(GameSessionChamber $sessionChamber): string
    {
        if (! $sessionChamber->isOnStep(ChamberStep::Completed)) {
            return 'In progress ('.$sessionChamber->step->label().')';
        }

        return $sessionChamber->is_correct ? 'Correct' : 'Incorrect';
    }

    private function formatDate(?CarbonInterface $date): ?string
    {
        return $date?->timezone(config('app.timezone'))->format('Y-m-d H:i:s');
    }

    private function fileName(string $extension): string
    {
        return 'museum-quest-results-'.now()->format('Y-m-d-His').'.'.$extension;
    }
}
