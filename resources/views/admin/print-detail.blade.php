<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Kunjungan - {{ $visit->name }}</title>
<style>
body{font:14px Arial,sans-serif;color:#172033;margin:32px;line-height:1.5}.toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}.toolbar a{color:#1757a6;text-decoration:none}h2,
p{text-align:center;margin:4px 0}.muted{color:#667085}.document{max-width:850px;margin:auto}.identity{margin-top:28px;border-collapse:collapse;width:100%}.identity th,.identity td{border:1px solid #cbd5e1;padding:10px;text-align:left;vertical-align:top}.identity
 th{width:30%;background:#eef3f9}.section{margin-top:24px;font-weight:bold}.purpose{border:1px solid #cbd5e1;padding:12px;min-height:45px;white-space:pre-wrap}@media print {
    body {
        margin: 15mm;
    }

    .no-print {
        display: none !important;
    }

    img {
        display: block !important;
        max-width: 100%;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
}
</style>
</head>
<body>
    <div class="document">
<div class="toolbar no-print"><a href="{{ route('admin.visits.show', $visit) }}">← Kembali ke Detail Kunjungan</a>
<button onclick="window.print()">Cetak / Simpan PDF</button>
</div>
<h2>DETAIL KUNJUNGAN</h2>
<p><strong>TU Departemen Teknik Perkapalan</strong></p>
<p>Institut Teknologi Sepuluh November</p><p class="muted">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
<table class="identity">
<tr><th>Jenis Pengunjung</th><td>{{ ucfirst($visit->visitor_type) }}</td></tr>
<tr><th>Nama Lengkap</th><td>{{ $visit->name }}</td></tr>
@if($visit->visitor_type === 'mahasiswa')
<tr>
    <th>NRP</th>
    <td>{{ $visit->nrp ?: '-' }}</td>
</tr>
<tr>
    <th>Departemen</th><td>
        {{ $visit->department ?: '-' }}</td>
    </tr>
    <tr>
        <th>Program Studi</th><td>{{ $visit->study_program ?: '-' }}</td>
    </tr>@if($visit->purpose === 'Mengurus surat')
<tr>
    <th>Jenjang Surat</th>
    <td>{{ $visit->letter_level ?: '-' }}</td>
</tr>
<tr>
    <th>Jenis Surat</th>
    <td>{{ $visit->letter_type ?: '-' }}</td>
</tr>
@endif
@else<tr><th>Asal Instansi</th><td>{{ $visit->origin ?: '-' }}</td></tr>@endif
<tr><th>Nomor WhatsApp</th>
<td>{{ $visit->phone ?: '-' }}</td>
</tr>
<tr><th>Tujuan Bertemu</th><td>{{ $visit->meeting_with ?: '-' }}</td></tr><tr><th>Tanggal Kunjungan</th><td>{{ $visit->visited_at->format('d/m/Y') }}</td></tr><tr><th>Waktu Kunjungan</th><td>{{ $visit->visited_at->format('H:i') }} WIB</td></tr>
</table>@if($visit->visitor_type === 'tamu' && $visit->photo)
    <div style="margin-top:24px;">
        <strong>Foto Wajah Tamu</strong><br>
        <img
            src="{{ asset('storage/' . $visit->photo) }}"
            alt="Foto wajah tamu"
            style="width:140px;height:140px;object-fit:cover;margin-top:8px;"
        >
    </div>
@endif
<div class="section">Keperluan Kunjungan</div><div class="purpose">{{ $visit->purpose }}</div><div class="section">Catatan</div><div class="purpose">{{ $visit->notes ?: 'Tidak ada catatan.' }}</div>
</div></body></html>