@extends('layouts.app')
@section('title', 'Edit Kunjungan')
@section('content')
<a href="{{ route('admin.visits.show', $visit) }}" class="back-link">← Kembali ke detail</a>
<div class="form-shell mx-auto mt-3">
 <div class="eyebrow">PERUBAHAN DATA</div><h1 class="h2 fw-bold">Edit Kunjungan</h1>
 <form method="POST" action="{{ route('admin.visits.update', $visit) }}" class="panel">
  @csrf @method('PUT')
  <div class="mb-3"><label class="form-label">Nama lengkap *</label><input class="form-control" name="name" value="{{ old('name', $visit->name) }}" required></div>
  @if($visit->visitor_type === 'mahasiswa')
   <div class="mb-3"><label class="form-label">NRP *</label><input class="form-control" name="nrp" value="{{ old('nrp', $visit->nrp) }}" required></div>
   <div class="mb-3"><label class="form-label">Departemen *</label><input class="form-control" name="department" value="{{ old('department', $visit->department) }}" required></div>
   <div class="mb-3"><label class="form-label">Program studi</label><input class="form-control" name="study_program" value="{{ old('study_program', $visit->study_program) }}"></div>
  @else
   <div class="mb-3"><label class="form-label">Asal instansi / perusahaan *</label><input class="form-control" name="origin" value="{{ old('origin', $visit->origin) }}" required></div>
   <div class="mb-3"><label class="form-label">Nomor HP</label><input class="form-control" name="phone" value="{{ old('phone', $visit->phone) }}"></div>
  @endif
  <div class="mb-3"><label class="form-label">Keperluan *</label><input class="form-control" name="purpose" value="{{ old('purpose', $visit->purpose) }}" required></div>
  <div class="mb-3"><label class="form-label">Bertemu dengan</label><input class="form-control" name="meeting_with" value="{{ old('meeting_with', $visit->meeting_with) }}"></div>
  <div class="mb-4"><label class="form-label">Keterangan</label><textarea class="form-control" name="notes" rows="3">{{ old('notes', $visit->notes) }}</textarea></div>
  <button class="btn btn-primary">Simpan Perubahan</button>
 </form>
</div>
@endsection
