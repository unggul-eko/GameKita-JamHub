@extends('layouts.app')
@section('title', $team->name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $team->name }}</h1>
        <p class="text-secondary">Ketua: {{ $team->captain->display_name ?: $team->captain->name }}</p>
    </div>
    @if(auth()->id() === $team->captain_id)
        <div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ route('teams.edit', $team) }}">Edit Tim</a></div>
    @endif
</div>
<p>{{ $team->description ?: 'Belum ada deskripsi tim.' }}</p>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Anggota</h2>
                <ul class="list-group list-group-flush">
                    @foreach($team->memberships->where('status','active') as $membership)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>{{ $membership->user->display_name ?: $membership->user->name }}{{ $membership->user_id === $team->captain_id ? ' (Ketua)' : '' }}</span>
                                <span class="badge badge-role">{{ $membership->developmentRole?->name ?? 'Belum ada role' }}</span>
                            </div>
                            @if(auth()->id() === $team->captain_id && $membership->user_id !== $team->captain_id)
                                <div class="d-flex gap-2 mt-2">
                                    <form method="POST" action="{{ route('teams.members.update-role', [$team, $membership]) }}" class="d-flex gap-2 flex-grow-1">@csrf @method('PUT')
                                        <select class="form-select form-select-sm" name="development_role_id">
                                            <option value="">Tanpa role</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" @selected($membership->development_role_id === $role->id)>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-outline-primary">Simpan Role</button>
                                    </form>
                                    <form method="POST" action="{{ route('teams.members.remove', [$team, $membership]) }}" onsubmit="return confirm('Keluarkan anggota ini dari tim?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Keluarkan</button></form>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>

                @if(auth()->id() === $team->captain_id)
                    <hr>
                    <form method="POST" action="{{ route('teams.transfer-captain', $team) }}">
                        @csrf
                        <label class="form-label">Alihkan Ketua Tim</label>
                        <div class="d-flex gap-2">
                            <select class="form-select" name="captain_id" required>
                                <option value="">Pilih anggota</option>
                                @foreach($team->memberships->where('status','active')->where('user_id','!=',$team->captain_id) as $membership)
                                    <option value="{{ $membership->user_id }}">{{ $membership->user->display_name ?: $membership->user->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary">Alihkan</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Lowongan yang Dibuat Otomatis</h2>
                @forelse($team->recruitments as $recruitment)
                    <div class="border-bottom py-2">
                        <a class="text-decoration-none" href="{{ route('recruitments.show', $recruitment) }}">{{ $recruitment->developmentRole->name }}</a>
                        <div><small class="text-secondary">{{ ucfirst($recruitment->status) }} · {{ $recruitment->slot_count }} slot</small></div>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada lowongan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
