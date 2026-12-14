<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kunjungan</title>

    <style>
        body {
            font: 13px Arial, sans-serif;
            color: #172033;
            margin: 32px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }

        th, td {
            border: 1px solid #bbb;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eef3f9;
        }

        .muted {
            color: #667085;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="display:flex;justify-content:space-between;gap:12px;margin-bottom:20px">
        <a href="{{ route('admin.dashboard') }}"
           style="color:#1757a6;text-decoration:none">
            ← Kembali ke Dashboard Admin
        </a>

        <button onclick="window.print()">
            Cetak / Simpan PDF
        </button>
    </div>

    <h2>LAPORAN KUNJUNGAN TAMU</h2>

    <p>
        TU Departemen Teknik Perkapalan<br>
        Institut Teknologi Sepuluh November
    </p>

    <p class="muted">
        Dicetak: {{ now()->format('d/m/Y H:i') }}
        · Jumlah data: {{ $visits->count() }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>NRP / Asal</th>
                <th>Keperluan</th>
                <th>Jenjang Surat</th>
                <th>Jenis Surat</th>
                <th>Tanggal & Jam</th>
            </tr>
        </thead>

        <tbody>
            @foreach($visits as $i => $v)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $v->name }}</td>
                    <td>{{ ucfirst($v->visitor_type) }}</td>
                    <td>{{ $v->nrp ?: $v->origin }}</td>
                    <td>{{ $v->purpose }}</td>
                    <td>{{ $v->letter_level ?: '-' }}</td>
                    <td>{{ $v->letter_type ?: '-' }}</td>
                    <td>{{ $v->visited_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>