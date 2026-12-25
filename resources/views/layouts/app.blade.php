<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8FAFF">
    <title>@yield('title', 'GameKita JamHub')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/gamekita-logo.svg') }}">
</head>
<body>
    <div class="site-shell">
        <header class="floating-nav-wrap">
            <nav class="floating-nav" aria-label="Navigasi utama">
                <a class="brand-lockup" href="{{ route('home') }}" aria-label="Beranda GameKita JamHub">
                    <span class="brand-frame" aria-hidden="true">
                        <img src="{{ asset('images/gamekita-logo.svg') }}" alt="">
                    </span>
                    <span class="brand-copy">
                        <strong>GameKita</strong>
                        <small>JAMHUB</small>
                    </span>
                </a>

                <div class="nav-links">
                    <a href="{{ route('opportunities.index') }}">Jams</a>
                    <a href="{{ route('recruitments.index') }}">Recruitment</a>
                    @auth
                        <a href="{{ route('dashboard') }}">My Page</a>
                        <a href="{{ route('teams.index') }}">Teams</a>
                    @else
                        <a href="{{ route('opportunities.index') }}">Explore</a>
                    @endauth
                </div>

                <div class="nav-actions">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a class="nav-sticker admin" href="{{ route('admin.dashboard') }}">Admin</a>
                        @endif
                        <a class="profile-chip" href="{{ route('profile.edit') }}">
                            <span>{{ strtoupper(substr(auth()->user()->display_name ?: auth()->user()->name, 0, 1)) }}</span>
                            {{ Str::limit(auth()->user()->display_name ?: auth()->user()->name, 13) }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="icon-button" type="submit" title="Keluar" aria-label="Keluar">↗</button>
                        </form>
                    @else
                        <a class="nav-login" href="{{ route('login') }}">Log in</a>
                        <a class="nav-cta" href="{{ route('register') }}">Join us <span>↗</span></a>
                    @endauth
                </div>

                <details class="mobile-menu">
                    <summary aria-label="Buka menu">☰</summary>
                    <div class="mobile-menu-panel">
                        <a href="{{ route('opportunities.index') }}">Jams</a>
                        <a href="{{ route('recruitments.index') }}">Recruitment</a>
                        @auth
                            <a href="{{ route('dashboard') }}">My Page</a>
                            <a href="{{ route('teams.index') }}">Teams</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}">Admin</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}">Log in</a>
                            <a href="{{ route('register') }}">Join us</a>
                        @endauth
                    </div>
                </details>
            </nav>
        </header>

        <main class="page-main">
            @if(session('success'))
                <div class="flash-message success"><span>✓</span>{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="flash-message danger">
                    <strong>Check this!</strong>
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="site-footer">
            <div class="footer-frame"><img src="{{ asset('images/gamekita-logo.svg') }}" alt="Logo GameKita"></div>
            <div>
                <strong>GameKita Community</strong>
                <p>PENS Game Development Community · Surabaya</p>
            </div>
            <a href="https://www.instagram.com/gamekita.pens" target="_blank" rel="noopener">@gamekita.pens ↗</a>
        </footer>
    </div>
</body>
</html>
