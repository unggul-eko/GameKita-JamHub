@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Dashboard</h1><p class="text-secondary mb-0">Halo, {{ $user->display_name ?: $user->name }}</p></div>
    <a href="{{ route('teams.create') }}" class="btn btn-primary">Buat Tim</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Tim Aktif</span><h2>{{ $user->teamMemberships->where('status','active')->count() }}</h2></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Lamaran</span><h2>{{ $user->recruitmentApplications->count() }}</h2></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Partisipasi</span><h2>{{ $participations->count() }}</h2></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Skills</span><h2>{{ $user->skills->count() }}</h2></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3"><div class="card-body"><h2 class="h5">Tim Saya</h2>
            @if($user->teamMemberships->isEmpty())
                <p class="text-secondary mb-0">Belum bergabung dengan tim.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($user->teamMemberships as $membership)
                        <li class="list-group-item d-flex justify-content-between">
                            <a href="{{ route('teams.show', $membership->team) }}">{{ $membership->team->name }}</a>
                            <span class="badge badge-role">{{ $membership->developmentRole?->name ?? 'Belum ada role' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div></div>

        <div class="card"><div class="card-body"><h2 class="h5">Riwayat Partisipasi</h2>
            @forelse($participations as $participation)
                <div class="border-bottom py-2 d-flex justify-content-between">
                    <div><strong>{{ $participation->opportunity->title }}</strong><div class="small text-secondary">{{ $participation->participant_type === 'team' ? 'Tim: '.($participation->team?->name ?? '-') : 'Individu' }}</div></div>
                    <span class="badge text-bg-secondary">{{ str($participation->status)->replace('_',' ')->title() }}</span>
                </div>
            @empty
                <p class="text-secondary mb-0">Belum ada riwayat partisipasi lomba.</p>
            @endforelse
        </div></div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3"><div class="card-body"><h2 class="h5">Bookmark Lomba</h2>
            @forelse($bookmarks as $bookmark)
                <div class="border-bottom py-2"><a class="text-decoration-none" href="{{ route('opportunities.show', $bookmark->slug) }}">{{ $bookmark->title }}</a></div>
            @empty
                <p class="text-secondary mb-0">Belum ada lomba yang disimpan.</p>
            @endforelse
        </div></div>

        <div class="card"><div class="card-body"><h2 class="h5">Lamaran Terakhir</h2>
            @forelse($user->recruitmentApplications as $application)
                <div class="border-bottom py-2 d-flex justify-content-between"><span>{{ $application->recruitment->team->name }} — {{ $application->recruitment->developmentRole->name }}</span><span class="badge text-bg-secondary">{{ ucfirst($application->status) }}</span></div>
            @empty
                <p class="text-secondary mb-0">Belum mengirim lamaran.</p>
            @endforelse
        </div></div>
    </div>
</div>
@endsection
