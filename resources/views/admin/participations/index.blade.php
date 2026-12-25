@extends('layouts.app')
@section('title', 'Tinjau Pendaftaran')
@section('content')
<h1 class="h3 mb-4">Pendaftaran Lomba</h1>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Lomba</th><th>Peserta</th><th>Jenis</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
@forelse($participations as $participation)<tr>
<td>{{ $participation->opportunity->title }}</td>
<td>{{ $participation->participant_type === 'team' ? $participation->team?->name : ($participation->user->display_name ?: $participation->user->name) }}</td>
<td>{{ str($participation->participant_type)->title() }}</td>
<td><span class="badge text-bg-secondary">{{ str($participation->status)->replace('_',' ')->title() }}</span></td>
<td>@if($participation->status === 'pending')<div class="d-flex gap-2"><form method="POST" action="{{ route('admin.participations.approve', $participation) }}">@csrf<button class="btn btn-success btn-sm">Setujui</button></form><form method="POST" action="{{ route('admin.participations.reject', $participation) }}">@csrf<button class="btn btn-outline-danger btn-sm">Tolak</button></form></div>@else<span class="text-secondary">Selesai ditinjau</span>@endif</td>
</tr>@empty<tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada pendaftaran.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-4">{{ $participations->links() }}</div>
@endsection
