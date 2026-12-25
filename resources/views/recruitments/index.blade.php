@extends('layouts.app')
@section('title', 'Recruitment Terbuka')
@section('content')
<section class="recruitment-heading">
    <div>
        <div class="eyebrow"><span class="live-dot"></span> TEAM OPEN SLOT</div>
        <h1>PILIH ROLE.<br><span>JOIN THE TEAM.</span></h1>
    </div>
    <div class="heading-sticker">HIRE<br>ME</div>
</section>

<form method="GET" action="{{ route('recruitments.index') }}" class="recruitment-filter">
    <label>
        <span>Cari tim, role, atau deskripsi</span>
        <input type="search" name="search" value="{{ $search }}" placeholder="Contoh: programmer, tim Pixel">
    </label>
    <button type="submit">Cari Recruitment <span>↗</span></button>
</form>

<div class="recruitment-grid">
    @forelse($recruitments as $recruitment)
        <article class="recruitment-card">
            <div class="recruitment-card-head">
                <span class="role-tag">{{ $recruitment->developmentRole->name }}</span>
                <span class="slot-pill">{{ $recruitment->availableSlots() }}/{{ $recruitment->slot_count }} SLOT</span>
            </div>
            <h2><a href="{{ route('recruitments.show', $recruitment) }}">{{ $recruitment->team->name }}</a></h2>
            <p>{{ Str::limit($recruitment->description, 150) ?: 'Semua member terbuka untuk mengajukan lamaran.' }}</p>
            <div class="recruitment-card-foot">
                <div><span>DEADLINE</span><strong>{{ $recruitment->deadline?->format('d M Y') ?: 'OPEN' }}</strong></div>
                <a href="{{ route('recruitments.show', $recruitment) }}" aria-label="Lihat recruitment {{ $recruitment->team->name }}">↗</a>
            </div>
        </article>
    @empty
        <div class="empty-state"><strong>NO OPEN SLOT!</strong><p>Belum ada recruitment yang cocok dengan pencarian.</p></div>
    @endforelse
</div>

<div class="pagination-wrap">{{ $recruitments->links() }}</div>
@endsection
