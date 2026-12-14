@extends('layouts.app')
@section('title', 'Kunjungan Berhasil')
@section('content')
<div class="success-card text-center mx-auto">
 <div class="success-icon">✓</div><h1 class="h2 fw-bold mt-3">Terima kasih!</h1>
 <p class="text-secondary">Data kunjungan Anda berhasil disimpan. Silakan menuju petugas TU untuk keperluan selanjutnya.</p>
 <a href="{{ route('home') }}" class="btn btn-primary mt-2">Kembali ke Halaman Utama</a>
</div>
@endsection
