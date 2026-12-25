@extends('layouts.app')
@section('title', 'Sinkronisasi Event Eksternal')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 mb-0">Sinkronisasi Event Eksternal</h1><form method="POST" action="{{ route('admin.event-sync.run') }}">@csrf<button class="btn btn-primary">Sinkronkan Sekarang</button></form></div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card"><div class="card-body"><h2 class="h5">Tambah Sumber JSON</h2><form method="POST" action="{{ route('admin.event-sync.sources.store') }}">@csrf<div class="mb-3"><label class="form-label">Nama Sumber</label><input class="form-control" name="name" required></div><div class="mb-3"><label class="form-label">URL JSON API/Feed</label><input type="url" class="form-control" name="base_url" required></div><div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="active" value="1" id="active" checked><label class="form-check-label" for="active">Aktif</label></div><button class="btn btn-primary">Tambah Sumber</button></form></div></div>
        <div class="card mt-3"><div class="card-body"><h2 class="h6">Format JSON yang Didukung</h2><code>[{"id":"1","title":"Nama Jam","url":"https://...","description":"..."}]</code><p class="small text-secondary mt-2 mb-0">Format juga mendukung array pada kunci <code>data</code>, <code>events</code>, atau <code>items</code>.</p></div></div>
    </div>
    <div class="col-lg-7">
        <div class="card mb-3"><div class="card-body"><h2 class="h5">Sumber Aktif</h2>@forelse($sources as $source)<div class="border-bottom py-2 d-flex justify-content-between align-items-center"><div><strong>{{ $source->name }}</strong><div class="small text-secondary">{{ $source->base_url }}</div><small>{{ $source->last_synced_at?->format('d M Y H:i') ?: 'Belum pernah sinkron' }}</small></div><form method="POST" action="{{ route('admin.event-sync.sources.toggle', $source) }}">@csrf<button class="btn btn-sm {{ $source->active ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $source->active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form></div>@empty<p class="text-secondary mb-0">Belum ada sumber.</p>@endforelse</div></div>
        <div class="card"><div class="card-body"><h2 class="h5">Riwayat Sinkronisasi</h2>@forelse($logs as $log)<div class="border-bottom py-2"><strong>{{ $log->eventSource?->name ?: 'Sumber dihapus' }}</strong> · {{ str($log->status)->title() }} · {{ $log->imported_count }} data<div class="small text-secondary">{{ $log->started_at?->format('d M Y H:i:s') }} @if($log->error_summary) — {{ $log->error_summary }} @endif</div></div>@empty<p class="text-secondary mb-0">Belum ada riwayat.</p>@endforelse</div></div>
    </div>
</div>
@endsection
