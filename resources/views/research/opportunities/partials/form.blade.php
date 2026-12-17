<div class="mb-3">
    <label class="form-label" for="title-{{ $prefix }}">Judul peluang *</label>
    <input class="form-control" id="title-{{ $prefix }}" name="title" value="{{ old('title', $opportunity->title ?? '') }}" required maxlength="200" placeholder="Contoh: Hibah Penelitian Pendidikan 2027">
</div>
<div class="row g-2 mb-3">
    <div class="col-md-6">
        <label class="form-label" for="type-{{ $prefix }}">Jenis *</label>
        <select class="form-select" id="type-{{ $prefix }}" name="type" required>
            @foreach($types as $key => $label)
                <option value="{{ $key }}" @selected(old('type', $opportunity->type ?? 'grant') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="organizer-{{ $prefix }}">Penyelenggara</label>
        <input class="form-control" id="organizer-{{ $prefix }}" name="organizer" value="{{ old('organizer', $opportunity->organizer ?? '') }}" maxlength="200">
    </div>
</div>
<div class="row g-2 mb-3">
    <div class="col-md-6">
        <label class="form-label" for="deadline-{{ $prefix }}">Tenggat</label>
        <input class="form-control" id="deadline-{{ $prefix }}" name="deadline" type="date" value="{{ old('deadline', isset($opportunity) ? $opportunity->deadline?->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="source-{{ $prefix }}">URL sumber</label>
        <input class="form-control" id="source-{{ $prefix }}" name="source_url" type="url" value="{{ old('source_url', $opportunity->source_url ?? '') }}" placeholder="https://">
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="description-{{ $prefix }}">Deskripsi</label>
    <textarea class="form-control" id="description-{{ $prefix }}" name="description" rows="2" maxlength="5000">{{ old('description', $opportunity->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="requirements-{{ $prefix }}">Persyaratan</label>
    <textarea class="form-control" id="requirements-{{ $prefix }}" name="requirements" rows="2" maxlength="3000">{{ old('requirements', $opportunity->requirements ?? '') }}</textarea>
</div>
