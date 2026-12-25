@extends('layouts.app')
@section('title', 'Masuk - GameKita JamHub')
@section('content')
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-body p-4">
<h1 class="h3 mb-3">Masuk</h1>
<form method="POST" action="{{ route('login') }}">
@csrf
<div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
<button class="btn btn-primary w-100">Masuk</button>
</form>
<p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div></div></div></div>
@endsection
