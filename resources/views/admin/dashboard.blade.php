@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="h3 mb-4">Dashboard Admin</h1>
<div class="row g-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Member</span><h2>{{ $memberCount }}</h2></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Tim</span><h2>{{ $teamCount }}</h2></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Lomba</span><h2>{{ $opportunityCount }}</h2></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><span class="text-secondary">Lomba Dipublikasi</span><h2>{{ $publishedOpportunityCount }}</h2></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><span class="text-secondary">Pendaftaran Menunggu</span><h2>{{ $pendingParticipationCount }}</h2></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><span class="text-secondary">Recruitment Terbuka</span><h2>{{ $openRecruitmentCount }}</h2></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><span class="text-secondary">Lomba Perlu Verifikasi</span><h2>{{ $pendingSyncCount }}</h2></div></div></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4">
    <a class="btn btn-primary" href="{{ route('admin.opportunities.index') }}">Kelola Lomba</a>
    <a class="btn btn-outline-primary" href="{{ route('admin.participations.index') }}">Tinjau Pendaftaran</a>
    <a class="btn btn-outline-primary" href="{{ route('admin.event-sync.index') }}">Sinkronisasi Eksternal</a>
    <a class="btn btn-outline-primary" href="{{ route('admin.event-suggestions.index') }}">Tinjau Saran Lomba</a>
</div>
@endsection
