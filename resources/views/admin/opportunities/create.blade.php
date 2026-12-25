@extends('layouts.app')
@section('title', 'Tambah Informasi Lomba')
@section('content')
<div class="card"><div class="card-body p-4"><h1 class="h3 mb-4">Tambah Informasi Lomba</h1>
<form method="POST" action="{{ route('admin.opportunities.store') }}" enctype="multipart/form-data">@csrf
@include('admin.opportunities.form')
<div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="verified" value="1" id="verified"><label class="form-check-label" for="verified">Sudah diverifikasi</label></div>
<div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="publish" value="1" id="publish"><label class="form-check-label" for="publish">Publikasikan langsung</label></div>
<button class="btn btn-primary">Simpan Lomba</button><a class="btn btn-light" href="{{ route('admin.opportunities.index') }}">Batal</a>
</form></div></div>
@endsection
