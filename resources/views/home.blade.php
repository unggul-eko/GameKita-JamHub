@extends('layouts.app')
@section('title', 'GameKita JamHub')
@section('content')
<section class="hero-stage">
    <div class="hero-copy">
        <div class="eyebrow"><span class="live-dot"></span> PENS GAME DEV COMMUNITY</div>
        <h1>BUAT GAME.<br><span>CARi TIM.</span><br>IKUT JAM.</h1>
        <p>JamHub GameKita untuk menemukan lomba, membuka recruit, dan mengumpulkan progress mingguan komunitas.</p>
        <div class="hero-actions">
            <a class="button button-primary" href="{{ route('opportunities.index') }}">Explore Jams <span>↗</span></a>
            @auth
                <a class="button button-secondary" href="{{ route('teams.create') }}">Bentuk Tim</a>
            @else
                <a class="button button-secondary" href="{{ route('register') }}">Join Community</a>
            @endauth
        </div>
    </div>

    <div class="hero-visual" aria-label="Live Jam spotlight">
        <div class="orbit-sticker sticker-yellow">LIVE<br>REPORT</div>
        <div class="orbit-sticker sticker-cyan">GAME<br>KITA!</div>
        <div class="screen-frame">
            <div class="screen-top"><span>NOW PLAYING</span><strong>GK-JAM 01</strong></div>
            <div class="screen-art">
                <div class="screen-sun"></div>
                <div class="screen-character"><span class="character-head"></span><span class="character-body"></span></div>
                <div class="screen-grid"></div>
            </div>
            <div class="screen-footer">
                <div><small>FEATURED JAM</small><strong>{{ $featuredOpportunity?->title ?? 'GameKita Challenge' }}</strong></div>
                <span class="mini-flag">PENS</span>
            </div>
        </div>
    </div>

    <aside class="jam-countdown">
        <div class="countdown-head"><span>LIVE JAM</span><strong>PATCH 01</strong></div>
        <div class="countdown-grid"><div><strong>02</strong><small>DAYS</small></div><div><strong>14</strong><small>HOURS</small></div><div><strong>36</strong><small>MINS</small></div></div>
        <a href="{{ route('opportunities.index') }}">Buka detail jam →</a>
    </aside>
</section>

<section class="bento-section" aria-label="Ringkasan JamHub">
    <article class="bento-card bento-feature">
        <span class="sticker-label sticker-pink">HOT JAM</span>
        <p class="mono-label">01 / DISCOVER</p>
        <h2>Temukan jam yang cocok dengan skill-mu.</h2>
        <a href="{{ route('opportunities.index') }}">Lihat semua lomba <span>→</span></a>
        <div class="feature-stat"><strong>{{ $opportunityCount }}</strong><small>LOMBA<br>TERBUKA</small></div>
    </article>

    <article class="bento-card bento-team">
        <p class="mono-label">02 / TEAM UP</p>
        <div class="team-avatars"><span>ART</span><span>DEV</span><span>DES</span><span>+</span></div>
        <h2>Bentuk tim.<br>Bagi role.</h2>
        <div class="team-stat"><strong>{{ $teamCount }}</strong><span>tim aktif</span></div>
    </article>

    <article class="bento-card bento-recruit">
        <p class="mono-label">03 / OPEN SLOT</p>
        <h2>{{ $recruitmentCount }} posisi<br>menunggu kamu</h2>
        <a class="button button-dark" href="{{ route('recruitments.index') }}">Cari Recruitment</a>
        <span class="recruit-arrow" aria-hidden="true">↗</span>
    </article>
</section>

<section class="community-strip">
    <div><span>WEEKLY REPORT</span><strong>SHIP YOUR PROGRESS</strong></div>
    <div class="ticker-line"><span>GAMEJAM</span><i>✦</i><span>GAMEDEV</span><i>✦</i><span>PENS</span><i>✦</i><span>TEAM UP</span></div>
</section>
@endsection
