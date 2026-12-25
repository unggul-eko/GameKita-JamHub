@extends('layouts.app')
@section('title', 'Edit Informasi Lomba')
@section('content')
<div class="card"><div class="card-body p-4"><h1 class="h3 mb-4">Edit Informasi Lomba</h1>
<div class="d-flex flex-wrap gap-2 mb-4"><form method="POST" action="{{ route('admin.opportunities.publish', $opportunity) }}">@csrf<button class="btn btn-success btn-sm">Verifikasi & Publikasikan</button></form><form method="POST" action="{{ route('admin.opportunities.unpublish', $opportunity) }}">@csrf<button class="btn btn-warning btn-sm">Unpublish</button></form><form method="POST" action="{{ route('admin.opportunities.close', $opportunity) }}">@csrf<button class="btn btn-secondary btn-sm">Tutup Pendaftaran</button></form><form method="POST" action="{{ route('admin.opportunities.archive', $opportunity) }}">@csrf<button class="btn btn-dark btn-sm">Arsipkan</button></form><form method="POST" action="{{ route('admin.opportunities.destroy', $opportunity) }}" onsubmit="return confirm('Hapus lomba ini?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Hapus</button></form></div>
<form method="POST" action="{{ route('admin.opportunities.update', $opportunity) }}" enctype="multipart/form-data">@csrf @method('PUT')
@include('admin.opportunities.form')
<div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="verified" value="1" id="verified" @checked($opportunity->verified)><label class="form-check-label" for="verified">Sudah diverifikasi</label></div>
<div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="publish" value="1" id="publish"><label class="form-check-label" for="publish">Publikasikan perubahan</label></div>
<button class="btn btn-primary">Simpan Perubahan</button><a class="btn btn-light" href="{{ route('admin.opportunities.index') }}">Kembali</a>
</form></div></div>
@endsection
