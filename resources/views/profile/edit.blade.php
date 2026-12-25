@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card"><div class="card-body p-4">
<h1 class="h3 mb-4">Edit Profile</h1>
<form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Nama Tampilan</label><input class="form-control" name="display_name" value="{{ old('display_name', $user->display_name ?: $user->name) }}" required></div>
<div class="mb-3"><label class="form-label">Bio</label><textarea class="form-control" name="bio" rows="4">{{ old('bio', $user->bio) }}</textarea></div>
<div class="mb-3"><label class="form-label">Skills</label><div class="row g-2">
@foreach($skills as $skill)<div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="skills[]" value="{{ $skill->id }}" id="skill-{{ $skill->id }}" {{ in_array($skill->id, old('skills', $user->skills->pluck('id')->all())) ? 'checked' : '' }}><label class="form-check-label" for="skill-{{ $skill->id }}">{{ $skill->name }}</label></div></div>@endforeach
</div></div>
<button class="btn btn-primary">Simpan Profile</button>
</form></div></div></div></div>
@endsection
