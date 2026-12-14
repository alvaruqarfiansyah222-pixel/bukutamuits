@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
<div class="login-shell mx-auto">
 <div class="eyebrow">AREA INTERNAL</div><h1 class="h2 fw-bold mt-2">Login Admin / Dosen</h1><p class="text-secondary mb-4">Masuk untuk melihat data dan riwayat kunjungan.</p>
 <form method="POST" action="{{ route('admin.login.process') }}" class="panel">
  @csrf
  <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" value="{{ old('username') }}" required autofocus></div>
  <div class="mb-4"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
  <button class="btn btn-primary w-100">Masuk</button>
 </form><a href="{{ route('home') }}" class="back-link d-inline-block mt-3">← Kembali ke halaman utama</a>
</div>
@endsection
