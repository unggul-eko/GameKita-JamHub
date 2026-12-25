@extends('layouts.app')
@section('title', 'Tim')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 mb-0">Daftar Tim</h1><a class="btn btn-primary" href="{{ route('teams.create') }}">Buat Tim</a></div>
<div class="row g-3">@forelse($teams as $team)<div class="col-md-4"><div class="card h-100"><div class="card-body"><h2 class="h5"><a class="text-decoration-none" href="{{ route('teams.show', $team) }}">{{ $team->name }}</a></h2><p class="text-secondary">{{ Str::limit($team->description, 100) ?: 'Belum ada deskripsi.' }}</p><span class="badge text-bg-light">{{ $team->memberships_count }} anggota</span></div></div></div>@empty<div class="col-12"><div class="alert alert-light">Belum ada tim.</div></div>@endforelse</div>
<div class="mt-4">{{ $teams->links() }}</div>
@endsection
