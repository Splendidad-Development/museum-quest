<?php

namespace App\Http\Controllers;

use App\Enums\ExportFormat;
use App\Exports\GameResultsExport;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportDownloadController extends Controller
{
    /**
     * Download the game results as an Excel workbook or a PDF.
     */
    public function show(ExportFormat $format, GameResultsExport $export): StreamedResponse|Response
    {
        return match ($format) {
            ExportFormat::Xlsx => $export->downloadXlsx(),
            ExportFormat::Pdf => $export->downloadPdf(),
        };
    }
}
