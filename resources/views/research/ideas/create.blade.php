@extends('layouts.app')

@section('title', 'Ide Penelitian Baru')
@section('page-heading', 'Ide penelitian baru')
@section('section', 'Research Idea Bank')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="{{ route('research.ideas.index') }}">Ide penelitian</a></li><li class="breadcrumb-item active">Baru</li></ol>
</nav>
<form method="POST" action="{{ route('research.ideas.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card card-clean">
                <div class="card-body p-4">
                    <div class="section-kicker mb-1">Formulasi ide</div>
                    <h1 class="h4 fw-bold mb-1">Mulai dari masalah yang nyata.</h1>
                    <p class="text-muted-2 small mb-4">Tidak perlu sempurna. Ide dapat disempurnakan melalui review dosen.</p>
                    <div class="mb-3"><label class="form-label" for="title">Judul ide *</label><input class="form-control" id="title" name="title" value="{{ old('title') }}" required maxlength="200" placeholder="Contoh: Pengaruh latihan fokus terhadap kesiapan menulis"></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="field">Bidang ilmu</label><input class="form-control" id="field" name="field" value="{{ old('field') }}" placeholder="Pendidikan Bahasa Indonesia"></div>
                        <div class="col-md-6"><label class="form-label" for="keywords">Kata kunci</label><input class="form-control" id="keywords" name="keywords" value="{{ old('keywords') }}" placeholder="literasi, fokus, menulis"></div>
                    </div>
                    <hr class="my-4">
                    <div class="mb-3"><label class="form-label" for="background">Latar belakang</label><textarea class="form-control" id="background" name="background" rows="4" placeholder="Konteks dan alasan ide ini penting…">{{ old('background') }}</textarea></div>
                    <div class="mb-3"><label class="form-label" for="problem">Identifikasi masalah</label><textarea class="form-control" id="problem" name="problem" rows="3" placeholder="Kesenjangan antara kondisi ideal dan kenyataan…">{{ old('problem') }}</textarea></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="objective">Tujuan</label><textarea class="form-control" id="objective" name="objective" rows="4" placeholder="Apa yang ingin dicapai?">{{ old('objective') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label" for="novelty">Novelty</label><textarea class="form-control" id="novelty" name="novelty" rows="4" placeholder="Apa yang membedakan ide ini?">{{ old('novelty') }}</textarea></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card card-clean">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2">Simpan ide</h2>
                    <p class="text-muted-2 small">Simpan sebagai draft untuk dilanjutkan nanti, atau langsung ajukan untuk ditinjau dosen.</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-brand" name="submit" value="1"><i class="bi bi-send me-1"></i>Simpan & ajukan</button>
                        <button class="btn btn-soft" name="submit" value="0"><i class="bi bi-save me-1"></i>Simpan sebagai draft</button>
                    </div>
                    <hr>
                    <div class="small text-muted-2"><i class="bi bi-info-circle me-1"></i>Status awal: Draft → Submitted → Reviewed → Approved → Developed.</div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
