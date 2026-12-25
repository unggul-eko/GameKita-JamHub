@extends('layouts.app')
@section('title', 'Jams - GameKita JamHub')
@section('content')
<section class="page-heading">
    <div>
        <div class="eyebrow"><span class="live-dot"></span> EVENT DIRECTORY</div>
        <h1>PILIH JAM,<br><span>SUBMIT BUILD.</span></h1>
    </div>
    <div class="heading-sticker">JAM<br>LIST</div>
</section>

<form method="GET" action="{{ route('opportunities.index') }}" class="jam-filter">
    <label class="filter-search">
        <span>Cari</span>
        <input type="search" name="search" value="{{ $search }}" placeholder="Nama jam / penyelenggara">
    </label>
    <label>
        <span>Kategori</span>
        <select name="category"><option value="">Semua</option><option value="game_jam" @selected($category === 'game_jam')>Game Jam</option><option value="competition" @selected($category === 'competition')>Competition</option><option value="workshop" @selected($category === 'workshop')>Workshop</option><option value="volunteer" @selected($category === 'volunteer')>Volunteer</option></select>
    </label>
    <label>
        <span>Sumber</span>
        <select name="source_type"><option value="">Semua</option><option value="internal" @selected($sourceType === 'internal')>Internal</option><option value="external" @selected($sourceType === 'external')>Eksternal</option></select>
    </label>
    <button type="submit">Filter <span>↗</span></button>
</form>

<div class="jam-grid">
@forelse($opportunities as $index => $opportunity)
    <article class="jam-card {{ $index % 5 === 0 ? 'jam-card-featured' : '' }}">
        <a class="jam-cover" href="{{ route('opportunities.show', $opportunity) }}">
            <div class="cover-art cover-art-{{ ($index % 4) + 1 }}">
                @if($opportunity->poster_image)
                    <img class="jam-poster" src="{{ asset('storage/'.$opportunity->poster_image) }}" alt="Poster {{ $opportunity->title }}">
                @endif
                <span class="cover-category">{{ str($opportunity->category)->replace('_', ' ')->upper() }}</span>
                <span class="cover-code">GK / 0{{ $index + 1 }}</span>
                <div class="cover-symbol"><i></i><i></i><i></i></div>
            </div>
        </a>
        <div class="jam-card-body">
            <div class="jam-meta">
                <span class="source-tag {{ $opportunity->source_type }}">{{ ucfirst($opportunity->source_type) }}</span>
                <span>{{ $opportunity->registration_deadline?->format('d M Y') ?? 'OPEN ENTRY' }}</span>
            </div>
            <h2><a href="{{ route('opportunities.show', $opportunity) }}">{{ $opportunity->title }}</a></h2>
            <p>{{ Str::limit($opportunity->description, 110) }}</p>
            <div class="jam-card-footer">
                <div class="engine-tag">{{ $opportunity->format ?: 'ANY ENGINE' }}</div>
                <a href="{{ route('opportunities.show', $opportunity) }}" aria-label="Lihat {{ $opportunity->title }}">↗</a>
            </div>
        </div>
    </article>
@empty
    <div class="empty-state"><strong>NO JAM FOUND!</strong><p>Coba ubah filter atau tunggu update community.</p></div>
@endforelse
</div>

<div class="pagination-wrap">{{ $opportunities->links() }}</div>
@endsection
