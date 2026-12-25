<div class="row g-3">
    <div class="col-md-8"><label class="form-label">Judul Lomba</label><input class="form-control" name="title" value="{{ old('title', $opportunity->title ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Kategori</label><select class="form-select" name="category" required>@foreach(['game_jam'=>'Game Jam','competition'=>'Competition','workshop'=>'Workshop','volunteer'=>'Volunteer Opportunity'] as $value=>$label)<option value="{{ $value }}" @selected(old('category', $opportunity->category ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Sumber</label><select class="form-select" name="source_type" required><option value="internal" @selected(old('source_type', $opportunity->source_type ?? 'internal') === 'internal')>Internal</option><option value="external" @selected(old('source_type', $opportunity->source_type ?? '') === 'external')>Eksternal</option></select></div>
    <div class="col-md-4"><label class="form-label">Mode Partisipasi</label><select class="form-select" name="participation_mode" required><option value="team" @selected(old('participation_mode', $opportunity->participation_mode ?? 'team') === 'team')>Tim</option><option value="individual" @selected(old('participation_mode', $opportunity->participation_mode ?? '') === 'individual')>Individu</option><option value="both" @selected(old('participation_mode', $opportunity->participation_mode ?? '') === 'both')>Individu & Tim</option></select></div>
    <div class="col-md-4"><label class="form-label">Penyelenggara</label><input class="form-control" name="organizer" value="{{ old('organizer', $opportunity->organizer ?? '') }}"></div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="5" required>{{ old('description', $opportunity->description ?? '') }}</textarea></div>
    <div class="col-12"><label class="form-label">Syarat/Kelayakan</label><textarea class="form-control" name="eligibility" rows="3">{{ old('eligibility', $opportunity->eligibility ?? '') }}</textarea></div>
    <div class="col-md-4"><label class="form-label">Format</label><input class="form-control" name="format" value="{{ old('format', $opportunity->format ?? '') }}" placeholder="Online / Offline / Hybrid"></div>
    <div class="col-md-4"><label class="form-label">Lokasi</label><input class="form-control" name="location" value="{{ old('location', $opportunity->location ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">URL Pendaftaran Resmi</label><input type="url" class="form-control" name="registration_url" value="{{ old('registration_url', $opportunity->registration_url ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Mulai</label><input type="datetime-local" class="form-control" name="starts_at" value="{{ old('starts_at', isset($opportunity) && $opportunity->starts_at ? $opportunity->starts_at->format('Y-m-d\TH:i') : '') }}"></div>
    <div class="col-md-4"><label class="form-label">Selesai</label><input type="datetime-local" class="form-control" name="ends_at" value="{{ old('ends_at', isset($opportunity) && $opportunity->ends_at ? $opportunity->ends_at->format('Y-m-d\TH:i') : '') }}"></div>
    <div class="col-md-4"><label class="form-label">Deadline Pendaftaran</label><input type="datetime-local" class="form-control" name="registration_deadline" value="{{ old('registration_deadline', isset($opportunity) && $opportunity->registration_deadline ? $opportunity->registration_deadline->format('Y-m-d\TH:i') : '') }}"></div>
    <div class="col-md-4"><label class="form-label">Nama Sumber Eksternal</label><input class="form-control" name="source_name" value="{{ old('source_name', $opportunity->source_name ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">URL Sumber</label><input type="url" class="form-control" name="source_url" value="{{ old('source_url', $opportunity->source_url ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">ID Sumber Eksternal</label><input class="form-control" name="source_identifier" value="{{ old('source_identifier', $opportunity->source_identifier ?? '') }}"></div>
    <div class="col-12">
        <label class="form-label">Poster atau Pamflet Lomba</label>
        <input type="file" class="form-control" name="poster_image" accept="image/jpeg,image/png,image/webp">
        <small class="text-secondary">Format JPG, PNG, atau WebP. Ukuran maksimal 4 MB.</small>
        @isset($opportunity)
            @if($opportunity->poster_image)
                <div class="poster-preview mt-3">
                    <img src="{{ asset('storage/'.$opportunity->poster_image) }}" alt="Poster {{ $opportunity->title }}">
                </div>
            @endif
        @endisset
    </div>
</div>
<hr>
