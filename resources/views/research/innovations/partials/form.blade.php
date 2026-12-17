<div class="mb-3">
    <label class="form-label" for="title-{{ $prefix }}">Judul inovasi *</label>
    <input class="form-control" id="title-{{ $prefix }}" name="title" value="{{ old('title', $innovation->title ?? '') }}" required maxlength="200" placeholder="Nama inovasi atau gagasan">
</div>
<div class="row g-2 mb-3">
    <div class="col-md-6">
        <label class="form-label" for="status-{{ $prefix }}">Tahap *</label>
        <select class="form-select" id="status-{{ $prefix }}" name="status" required>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $innovation->status ?? 'idea') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="hki-{{ $prefix }}">Nomor HKI</label>
        <input class="form-control" id="hki-{{ $prefix }}" name="hki_number" value="{{ old('hki_number', $innovation->hki_number ?? '') }}" maxlength="100" placeholder="Jika sudah terdaftar">
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="problem-{{ $prefix }}">Masalah yang dijawab</label>
    <textarea class="form-control" id="problem-{{ $prefix }}" name="problem" rows="2" maxlength="2000">{{ old('problem', $innovation->problem ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="solution-{{ $prefix }}">Solusi / cara kerja</label>
    <textarea class="form-control" id="solution-{{ $prefix }}" name="solution" rows="2" maxlength="2000">{{ old('solution', $innovation->solution ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="target-{{ $prefix }}">Pengguna sasaran</label>
    <input class="form-control" id="target-{{ $prefix }}" name="target_users" value="{{ old('target_users', $innovation->target_users ?? '') }}" maxlength="500" placeholder="Contoh: mahasiswa, guru, komunitas literasi">
</div>
<div class="mb-3">
    <label class="form-label" for="description-{{ $prefix }}">Deskripsi</label>
    <textarea class="form-control" id="description-{{ $prefix }}" name="description" rows="2" maxlength="5000">{{ old('description', $innovation->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="potential-{{ $prefix }}">Potensi & keberlanjutan</label>
    <textarea class="form-control" id="potential-{{ $prefix }}" name="potential" rows="2" maxlength="2000">{{ old('potential', $innovation->potential ?? '') }}</textarea>
</div>
