<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 28px 24px; }
        body { font-family: "DejaVu Sans", sans-serif; color: #1e293b; font-size: 9px; line-height: 1.45; }
        .header { border-bottom: 2px solid #6d28d9; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 15px; font-weight: bold; color: #5b21b6; }
        .subtitle { color: #64748b; font-size: 8px; margin-top: 2px; }
        .meta { color: #64748b; font-size: 8px; margin-top: 4px; }
        h1 { font-size: 16px; margin: 10px 0 4px; color: #1e293b; }
        h2 { font-size: 11px; margin: 18px 0 6px; color: #5b21b6; border-left: 3px solid #c9a227; padding-left: 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; page-break-inside: auto; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th { background: #6d28d9; color: #fff; text-align: left; padding: 4px 5px; font-size: 8px; }
        td { border: 1px solid #e2e8f0; padding: 3px 5px; font-size: 8px; vertical-align: top; }
        tbody tr:nth-child(even) td { background: #f8f7fc; }
        .empty { color: #64748b; font-style: italic; padding: 6px 0; }
        .footer { margin-top: 18px; border-top: 1px solid #e2e8f0; padding-top: 6px; color: #64748b; font-size: 7px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">dlhypnowrite — Dr Mimin Sahmini</div>
        <div class="subtitle">Learn • Focus • Create • Research • Innovate</div>
        <div class="meta">Dibuat {{ $generatedAt->format('d/m/Y H:i') }} · Sistem pelaporan akademik, riset, dan PWA</div>
    </div>

    <h1>{{ $title }}</h1>

    @foreach($sections as $section)
        <h2>{{ $section['title'] }}</h2>
        @if(empty($section['rows']))
            <div class="empty">Belum ada data untuk bagian ini.</div>
        @else
            <table>
                <thead>
                    <tr>
                        @foreach($section['columns'] as $column)
                            <th>{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($section['rows'] as $row)
                        <tr>
                            @foreach($row as $cell)
                                <td>{{ $cell === null || $cell === '' ? '—' : $cell }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach

    <div class="footer">Dokumen ini dihasilkan otomatis oleh dlhypnowrite. Hak cipta karya dan data tetap pada pemiliknya.</div>
</body>
</html>
