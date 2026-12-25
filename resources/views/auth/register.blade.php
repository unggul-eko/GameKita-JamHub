@extends('layouts.app')
@section('title', 'Daftar - GameKita JamHub')
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card"><div class="card-body p-4">
<h1 class="h3 mb-3">Buat Akun</h1>
<form method="POST" action="{{ route('register') }}">
@csrf
<div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
<div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" minlength="8" required></div>
<div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" class="form-control" name="password_confirmation" required></div>
<button class="btn btn-primary w-100">Daftar</button>
</form>
<p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div></div></div></div>
@endsection
