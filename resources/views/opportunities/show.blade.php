@extends('layouts.app')
@section('title', $opportunity->title)
@section('content')
<section class="detail-heading">
    <div>
        <div class="jam-meta"><span class="source-tag {{ $opportunity->source_type }}">{{ ucfirst($opportunity->source_type) }}</span><span>{{ str($opportunity->category)->replace('_',' ')->upper() }}</span></div>
        <h1>{{ $opportunity->title }}</h1>
        <p>by {{ $opportunity->organizer ?: 'PENS GameKita Community' }}</p>
    </div>
    <div class="detail-sticker">OPEN<br>ENTRY</div>
</section>

<div class="jam-detail-grid">
    <article class="detail-main">
        <div class="detail-cover cover-art-{{ $opportunity->category === 'game_jam' ? '1' : '2' }}">
            @if($opportunity->poster_image)
                <img class="detail-poster" src="{{ asset('storage/'.$opportunity->poster_image) }}" alt="Poster {{ $opportunity->title }}">
            @else
                <div class="detail-cover-frame"><div></div><span>{{ $opportunity->format ?: 'GAME JAM' }}</span></div>
            @endif
        </div>

        <div class="detail-description">
            <div class="section-kicker">01 / ABOUT THE JAM</div>
            <p>{{ $opportunity->description }}</p>

            @if($opportunity->eligibility)
                <div class="section-kicker">02 / ELIGIBILITY</div>
                <p>{{ $opportunity->eligibility }}</p>
            @endif

            @if($opportunity->source_type === 'external' && $opportunity->registration_url)
                <div class="external-note">Pendaftaran resmi ada di penyelenggara. Laman JamHub mencatat status sebagai <strong>self-reported</strong>.</div>
            @endif
        </div>

        @auth
            <div class="detail-suggestion">
                <div class="section-kicker">COMMUNITY SUGGESTION</div>
                <form method="POST" action="{{ route('opportunities.suggest') }}">
                    @csrf
                    <input class="form-control" name="title" placeholder="Nama lomba eksternal" required>
                    <input type="url" class="form-control" name="url" placeholder="https://official-event.com" required>
                    <textarea class="form-control" name="note" rows="2" placeholder="Catatan untuk Admin"></textarea>
                    <button class="button button-primary" type="submit">Kirim Saran</button>
                </form>
            </div>
        @endauth
    </article>

    <aside class="detail-sidebar">
        <div class="detail-info-card">
            <div class="detail-info-row"><span>FORMAT</span><strong>{{ $opportunity->format ?: 'Belum ditentukan' }}</strong></div>
            <div class="detail-info-row"><span>LOCATION</span><strong>{{ $opportunity->location ?: 'Online / TBD' }}</strong></div>
            <div class="detail-info-row"><span>START</span><strong>{{ $opportunity->starts_at?->format('d M Y') ?: 'TBD' }}</strong></div>
            <div class="detail-info-row"><span>DEADLINE</span><strong>{{ $opportunity->registration_deadline?->format('d M Y') ?: 'OPEN' }}</strong></div>
            <div class="detail-info-row"><span>MODE</span><strong>{{ str($opportunity->participation_mode)->upper() }}</strong></div>
        </div>

        <div class="detail-action-card">
            @auth
                @if(in_array($opportunity->participation_mode, ['individual', 'both'], true))
                    <form method="POST" action="{{ route('opportunities.register-individual', $opportunity) }}">@csrf<button class="button button-primary w-100">Daftar Individu <span>↗</span></button></form>
                @endif

                @if(in_array($opportunity->participation_mode, ['team', 'both'], true))
                    <form method="POST" action="{{ route('opportunities.register-team', $opportunity) }}">
                        @csrf
                        <label class="form-label">Daftarkan tim yang dipimpin</label>
                        <select class="form-select" name="team_id" required><option value="">Pilih tim</option>@foreach(auth()->user()->teams()->wherePivot('status', 'active')->where('captain_id', auth()->id())->get() as $team)<option value="{{ $team->id }}">{{ $team->name }}</option>@endforeach</select>
                        <button class="button button-secondary w-100 mt-2" type="submit">Submit Team <span>↗</span></button>
                    </form>
                @endif

                <form method="POST" action="{{ route('opportunities.bookmark', $opportunity) }}">@csrf<button class="bookmark-button w-100" type="submit">♡ SAVE TO MY PAGE</button></form>
            @else
                <p>Masuk untuk submit build atau mendaftarkan tim.</p>
                <a class="button button-primary w-100" href="{{ route('login') }}">Log in <span>↗</span></a>
            @endauth

            @if($opportunity->source_type === 'external' && $opportunity->registration_url)
                <a class="official-link" href="{{ $opportunity->registration_url }}" target="_blank" rel="noopener">Official registration ↗</a>
            @endif
        </div>
    </aside>
</div>
@endsection
