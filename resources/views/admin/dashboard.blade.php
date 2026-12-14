@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4"><div><div class="eyebrow">PANEL PENGELOLAAN</div><h1 class="h2 fw-bold mb-1">Dashboard</h1><p class="text-secondary mb-0">Ringkasan kunjungan TU Teknik Perkapalan.</p></div><a href="{{ route('admin.visits') }}" class="btn btn-primary">Lihat semua riwayat →</a></div>
<div class="row g-3 mb-4">
 @foreach([['Total kunjungan',$total,'#'],['Hari ini',$today,'◷'],['Mahasiswa',$students,'🎓'],['Tamu',$guests,'👥']] as $stat)
 <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon">{{ $stat[2] }}</div><div class="stat-number">{{ number_format($stat[1]) }}</div><div class="text-secondary">{{ $stat[0] }}</div></div></div>
 @endforeach
</div>
<div class="panel"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Kunjungan terbaru</h2><a href="{{ route('admin.visits') }}">Lihat semua</a></div>
 @include('admin.table', ['visits' => $latest])
</div>
@endsection
