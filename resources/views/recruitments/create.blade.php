@extends('layouts.app')
@section('title', 'Buat Recruitment')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card"><div class="card-body p-4"><h1 class="h3 mb-4">Lowongan untuk {{ $team->name }}</h1>
<form method="POST" action="{{ route('recruitments.store', $team) }}">@csrf
<div class="mb-3"><label class="form-label">Development Role</label><select class="form-select" name="development_role_id" required><option value="">Pilih role</option>@foreach($roles as $role)<option value="{{ $role->id }}" {{ old('development_role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Jumlah Slot</label><input type="number" min="1" max="20" class="form-control" name="slot_count" value="{{ old('slot_count', 1) }}" required></div>
<div class="mb-3"><label class="form-label">Deadline</label><input type="datetime-local" class="form-control" name="deadline" value="{{ old('deadline') }}"></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="4">{{ old('description') }}</textarea></div>
<button class="btn btn-primary">Publikasikan</button><a class="btn btn-light" href="{{ route('teams.show', $team) }}">Batal</a>
</form></div></div></div></div>
@endsection
