@foreach($sections as $section)
    <div class="card card-clean mb-4">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0">{{ $section['title'] }}</h2>
                    <div class="text-muted-2" style="font-size:.72rem;">{{ count($section['rows']) }} baris data</div>
                </div>
                <span class="badge badge-soft">{{ count($section['columns']) }} kolom</span>
            </div>
            @if(empty($section['rows']))
                <div class="empty-state py-4"><i class="bi bi-inbox"></i>Belum ada data untuk bagian ini.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                @foreach($section['columns'] as $column)
                                    <th class="text-nowrap">{{ $column }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($section['rows'] as $row)
                                <tr>
                                    @foreach($row as $cell)
                                        <td class="small">{{ $cell === null || $cell === '' ? '—' : $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endforeach
