@extends('layouts.app')
@section('title', 'Edit Tim')
@section('content')
<div class="card"><div class="card-body p-4"><h1 class="h3 mb-4">Edit Tim</h1>
<form method="POST" action="{{ route('teams.update', $team) }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Nama Tim</label><input class="form-control" name="name" value="{{ old('name', $team->name) }}" required></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="4">{{ old('description', $team->description) }}</textarea></div>
<button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="{{ route('teams.show', $team) }}">Batal</a>
</form></div></div>
@endsection
