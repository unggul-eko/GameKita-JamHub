@extends('layouts.app')
@section('title', 'Kelola Informasi Lomba')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 mb-0">Kelola Informasi Lomba</h1><a class="btn btn-primary" href="{{ route('admin.opportunities.create') }}">Tambah Lomba</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Judul</th><th>Kategori</th><th>Sumber</th><th>Status</th><th></th></tr></thead><tbody>@forelse($opportunities as $opportunity)<tr><td><strong>{{ $opportunity->title }}</strong><br><small class="text-secondary">{{ $opportunity->organizer }}</small></td><td>{{ str($opportunity->category)->replace('_',' ')->title() }}</td><td>{{ ucfirst($opportunity->source_type) }}</td><td><span class="badge text-bg-secondary">{{ str($opportunity->status)->replace('_',' ')->title() }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.opportunities.edit', $opportunity) }}">Edit</a></td></tr>@empty<tr><td colspan="5" class="text-center text-secondary py-4">Belum ada informasi lomba.</td></tr>@endforelse</tbody></table></div></div>
<div class="mt-4">{{ $opportunities->links() }}</div>
@endsection
