<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $proposal->title }}</title>
    <style>
        @page { margin: 34px 38px; }
        body { font-family: "DejaVu Sans", sans-serif; color: #1e293b; font-size: 10px; line-height: 1.65; }
        .header { border-bottom: 2px solid #6d28d9; padding-bottom: 10px; margin-bottom: 16px; }
        .brand { color: #5b21b6; font-size: 15px; font-weight: bold; }
        .tagline { color: #64748b; font-size: 8px; margin-top: 2px; }
        h1 { font-size: 18px; margin: 16px 0 8px; line-height: 1.3; }
        .meta { color: #64748b; font-size: 9px; margin-bottom: 4px; }
        h2 { font-size: 12px; color: #5b21b6; margin: 18px 0 6px; border-left: 3px solid #c9a227; padding-left: 7px; }
        p { margin: 0 0 7px; text-align: justify; }
        .empty { color: #64748b; font-style: italic; }
        .footer { margin-top: 22px; border-top: 1px solid #e2e8f0; padding-top: 7px; color: #64748b; font-size: 7px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">dlhypnowrite — Dr Mimin Sahmini</div>
        <div class="tagline">Learn • Focus • Create • Research • Innovate</div>
    </div>

    <h1>{{ $proposal->title }}</h1>
    <div class="meta">Diajukan oleh: {{ $proposal->user?->name ?? '—' }} @if($proposal->user?->identifier) · {{ $proposal->user->identifier }} @endif</div>
    <div class="meta">Status: {{ ucfirst(str_replace('_', ' ', $proposal->status)) }} · Dibuat {{ $generatedAt->format('d/m/Y H:i') }}</div>
    @if($proposal->idea)<div class="meta">Ide penelitian: {{ $proposal->idea->title }}</div>@endif

    @foreach($proposal->sections()->orderBy('sort_order')->get() as $section)
        <h2>{{ $section->title }}</h2>
        @if(trim((string) $section->content) === '')
            <p class="empty">Belum diisi.</p>
        @else
            @foreach(preg_split('/\r\n|\r|\n/', trim((string) $section->content)) as $line)
                @if(trim($line) === '')
                    <p>&nbsp;</p>
                @else
                    <p>{{ $line }}</p>
                @endif
            @endforeach
        @endif
    @endforeach

    <div class="footer">Dokumen ini dihasilkan otomatis oleh dlhypnowrite. Periksa kembali isi sebelum diajukan.</div>
</body>
</html>
