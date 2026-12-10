<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Museum Quest results</title>
    <style>
        @page { margin: 24px 20px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 7px; color: #060e1c; }
        h1 { font-size: 14px; margin: 0 0 4px; }
        .meta { font-size: 8px; color: #4b5563; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #060e1c; color: #ffedc7; text-align: left; padding: 4px 3px; }
        td { border-bottom: 1px solid #e5e7eb; padding: 3px; vertical-align: top; }
        tr:nth-child(even) td { background: #f5f7ff; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
    <h1>Museum Quest · The Architecture of Skin — game results</h1>
    <p class="meta">
        Generated {{ $generatedAt }} ({{ config('app.timezone') }})
        · {{ $totalSessions }} sessions · {{ $completedSessions }} completed
    </p>

    <table>
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $value)
                        <td>{{ $value }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}">No game sessions yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
