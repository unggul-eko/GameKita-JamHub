@extends('layouts.app')
@section('title', 'Recruitment ' . $recruitment->developmentRole->name)
@section('content')
<div class="row g-3 recruitment-detail-layout">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <span class="badge badge-role mb-2">{{ $recruitment->developmentRole->name }}</span>
                <h1 class="h3">{{ $recruitment->team->name }}</h1>
                <p>{{ $recruitment->description ?: 'Semua member dapat mengajukan lamaran untuk bergabung.' }}</p>

                <div class="row text-secondary small">
                    <div class="col-sm-4"><strong>Slot</strong><br>{{ $recruitment->availableSlots() }} tersedia / {{ $recruitment->slot_count }}</div>
                    <div class="col-sm-4"><strong>Status</strong><br>{{ ucfirst($recruitment->status) }}</div>
                    <div class="col-sm-4"><strong>Deadline</strong><br>{{ $recruitment->deadline?->format('d M Y H:i') ?: 'Tidak ditentukan' }}</div>
                </div>

                @auth
                    @if(auth()->id() !== $recruitment->team->captain_id && $recruitment->status === 'open')
                        <hr>
                        <form method="POST" action="{{ route('recruitments.apply', $recruitment) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Pesan Lamaran</label>
                                <textarea class="form-control" name="message" rows="3" maxlength="1000">{{ old('message') }}</textarea>
                            </div>
                            <button class="btn btn-primary">Ajukan Lamaran — menunggu persetujuan ketua</button>
                        </form>
                    @elseif(auth()->id() === $recruitment->team->captain_id)
                        <hr>
                        <div class="alert alert-info mb-0">Anda adalah ketua tim. Tinjau lamaran pada panel di sebelah kanan dan terima atau tolak setiap lamaran.</div>
                    @endif
                @else
                    @if($recruitment->status === 'open')
                        <hr>
                        <a class="btn btn-primary" href="{{ route('login') }}">Masuk untuk Mengajukan Lamaran</a>
                        <a class="btn btn-outline-primary" href="{{ route('register') }}">Daftar Member</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Lamaran</h2>
                @auth
                    @if(auth()->id() === $recruitment->team->captain_id)
                        @forelse($recruitment->applications as $application)
                            <div class="border-bottom py-3">
                                <strong>{{ $application->user->display_name ?: $application->user->name }}</strong>
                                @if($application->user->skills->isNotEmpty())
                                    <div class="mt-1">
                                        @foreach($application->user->skills as $skill)
                                            <span class="badge badge-role">{{ $skill->name }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="small text-secondary my-2">{{ $application->message ?: 'Tidak ada pesan.' }}</div>
                                <span class="badge text-bg-secondary mb-2">{{ ucfirst($application->status) }}</span>
                                @if($application->status === 'pending')
                                    <div class="d-flex gap-2">
                                        <form method="POST" action="{{ route('applications.accept', $application) }}">@csrf<button class="btn btn-success btn-sm">Terima</button></form>
                                        <form method="POST" action="{{ route('applications.reject', $application) }}">@csrf<button class="btn btn-outline-danger btn-sm">Tolak</button></form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-secondary mb-0">Belum ada lamaran.</p>
                        @endforelse
                    @else
                        <p class="text-secondary mb-0">Daftar lamaran hanya dapat dilihat oleh ketua tim.</p>
                    @endif
                @else
                    <p class="text-secondary mb-0">Masuk sebagai member untuk mengajukan atau memantau lamaran.</p>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
