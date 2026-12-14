@extends('layouts.app')

@section('title', 'Detail Kunjungan')

@section('content')
<a href="{{ route('admin.visits') }}" class="back-link">← Kembali ke riwayat</a>

<div class="panel mt-3">
    <div class="d-flex justify-content-between">
        <div>
            <div class="eyebrow">DETAIL KUNJUNGAN</div>
            <h1 class="h3 fw-bold">{{ $visit->name }}</h1>
        </div>
        <span class="type-pill {{ $visit->visitor_type }}">
            {{ ucfirst($visit->visitor_type) }}
        </span>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.visits.print-detail', $visit) }}"
           target="_blank"
           class="btn btn-primary btn-sm">
            Cetak / Simpan PDF
        </a>
    </div>

    <hr>

    @if($visit->visitor_type === 'tamu' && $visit->photo)
        <div class="mb-4">
            <div class="detail-label mb-2">Foto wajah tamu</div>
            <a href="{{ asset('storage/' . $visit->photo) }}" target="_blank">
                <img src="{{ asset('storage/' . $visit->photo) }}" alt="Foto wajah {{ $visit->name }}"
                     style="width:180px;height:180px;object-fit:cover;border-radius:14px;border:1px solid #dbe5f2;">
            </a>
        </div>
    @endif

    <div class="row g-3">
        @foreach([
            'NRP' => $visit->nrp,
            'Departemen' => $visit->department,
            'Program Studi' => $visit->study_program,
            'Asal Instansi' => $visit->origin,
            'Nomor WhatsApp' => $visit->phone,
            'Keperluan' => $visit->purpose,
            'Jenjang Surat' => $visit->letter_level,
            'Jenis Surat' => $visit->letter_type,
            'Bertemu Dengan' => $visit->meeting_with,
            'Tanggal' => $visit->visited_at->format('d/m/Y H:i'),
            'Keterangan' => $visit->notes
        ] as $label => $value)

            @if($value)
                <div class="col-md-6">
                    <div class="detail-label">{{ $label }}</div>
                    <div>{{ $value }}</div>
                </div>
            @endif

        @endforeach
    </div>

    <hr>

    <form method="POST"
          action="{{ route('admin.visits.destroy', $visit) }}"
          onsubmit="return confirm('Yakin ingin menghapus data kunjungan ini?')">

        @csrf
        @method('DELETE')

        <button class="btn btn-outline-danger btn-sm">
            Hapus data
        </button>
    </form>
</div>
@endsection