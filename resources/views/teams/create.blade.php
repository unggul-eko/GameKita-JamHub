@extends('layouts.app')
@section('title', 'Buat Tim')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <h1 class="h3 mb-2">Buat Tim Baru</h1>
                <p class="text-secondary">Saat tim dibuat, lowongan recruitment otomatis dibuat untuk setiap role dan jumlah slot yang dipilih.</p>

                <form method="POST" action="{{ route('teams.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Tim</label>
                        <input class="form-control" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <h2 class="h5 mb-3">Role yang dibutuhkan</h2>
                    <div class="border rounded p-3 mb-4">
                        @foreach($roles as $role)
                            <div class="row align-items-center py-2 border-bottom">
                                <div class="col-md-7">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="role_ids[]"
                                            value="{{ $role->id }}"
                                            id="role-{{ $role->id }}"
                                            {{ in_array($role->id, old('role_ids', [])) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="role-{{ $role->id }}">
                                            {{ $role->name }}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small mb-1" for="slot-{{ $role->id }}">Jumlah slot</label>
                                    <input
                                        type="number"
                                        min="1"
                                        max="20"
                                        class="form-control"
                                        name="slot_counts[{{ $role->id }}]"
                                        id="slot-{{ $role->id }}"
                                        value="{{ old('slot_counts.'.$role->id, 1) }}"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="btn btn-primary">Buat Tim dan Recruitment</button>
                    <a class="btn btn-light" href="{{ route('teams.index') }}">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
