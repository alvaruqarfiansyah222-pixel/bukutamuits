@extends('layouts.app')
@section('title', 'Halaman Utama')
@section('content')
<div class="welcome text-center mx-auto">
  <div class="eyebrow">INSTITUT TEKNOLOGI SEPULUH NOPEMBER</div>
  <h1 class="display-5 fw-bold mt-3">Selamat Datang</h1>
  <p class="lead text-secondary">Buku Tamu TU Departemen Teknik Perkapalan</p>
  <p class="text-secondary mb-4">Silakan pilih jenis kunjungan Anda untuk melanjutkan pengisian data.</p>
  <div class="row g-3 justify-content-center">
    <div class="col-md-5"><a class="choice-card" href="{{ route('visit.student') }}"><div class="choice-icon blue">🎓</div><h3>Mahasiswa</h3><p>Untuk mahasiswa ITS yang memiliki keperluan ke TU.</p><span>Isi formulir <b>→</b></span></a></div>
    <div class="col-md-5"><a class="choice-card" href="{{ route('visit.guest') }}"><div class="choice-icon green">👥</div><h3>Tamu</h3><p>Untuk pengunjung dari instansi, perusahaan, atau umum.</p><span>Isi formulir <b>→</b></span></a></div>
  </div>
  <a class="admin-link" href="{{ route('admin.login') }}">Login Admin / Dosen</a>
</div>
@endsection
