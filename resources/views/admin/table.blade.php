<div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Nama</th><th>Jenis</th><th>Keperluan</th><th>Tanggal & Jam</th><th></th></tr></thead><tbody>
@forelse($visits as $visit)
<tr><td class="fw-semibold">{{ $visit->name }}
    <div class="small text-secondary">
        {{ $visit->nrp ?: $visit->origin }}
    </div>
</td>
<td>
    <span class="type-pill {{ $visit->visitor_type }}">{{ ucfirst($visit->visitor_type) }}</span>
</td>
<td>
    {{ $visit->purpose }}
</td>
<td>
    {{ $visit->visited_at->format('d/m/Y H:i') }}
</td>
<td>
    <a href="{{ route('admin.visits.show', $visit) }}">Detail</a>
</td>
</tr>
@empty<tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data kunjungan.</td></tr>@endforelse
</tbody></table></div>
