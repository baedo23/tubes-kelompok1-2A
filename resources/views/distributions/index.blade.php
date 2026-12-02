@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Berita Acara & Bukti Penyaluran Lapangan</h4>
        <p class="text-muted small mb-0">Dokumentasi serah terima makanan untuk pelaporan dampak CSR</p>
    </div>
    <div class="d-flex gap-2">
        <input type="text" id="tableSearch" class="form-control form-control-sm" style="max-width: 220px;" placeholder="Cari kurir atau kode...">
        <a href="{{ route('distributions.create') }}" class="btn btn-emerald btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Input Penyaluran
        </a>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table table-modern mb-0" id="dataTable">
            <thead>
                <tr>
                    <th>Kode Klaim</th>
                    <th>Mitra & Penerima</th>
                    <th>Petugas / Kurir</th>
                    <th>Porsi & Waktu Serah Terima</th>
                    <th>Bukti Foto</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributions as $dist)
                <tr>
                    <td><span class="pickup-badge">{{ $dist->claim->pickup_code ?? '-' }}</span></td>
                    <td>
                        <div class="fw-bold">{{ $dist->claim->foodSurplus->merchant->business_name ?? '-' }}</div>
                        <small class="text-muted"><i class="bi bi-arrow-right"></i> {{ $dist->claim->recipient->organization_name ?? '-' }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $dist->courier_name }}</div>
                        <small class="text-muted">{{ $dist->notes ?? '-' }}</small>
                    </td>
                    <td>
                        <strong>{{ $dist->portions_delivered }} Porsi</strong>
                        <div class="small text-muted">{{ $dist->distributed_at->format('d M Y, H:i') }}</div>
                    </td>
                    <td>
                        @if($dist->proof_photo)
                            <a href="{{ asset('storage/' . $dist->proof_photo) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-image"></i> Lihat Foto
                            </a>
                        @else
                            <span class="badge badge-soft-slate">Tanpa Foto</span>
                        @endif
                    </td>
                    <td>
                        @if($dist->status === 'delivered')
                            <span class="badge badge-soft-success">Tersalurkan</span>
                        @else
                            <span class="badge badge-soft-warning">Dijadwalkan</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('distributions.edit', $dist) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('distributions.destroy', $dist) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan penyaluran ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada dokumentasi penyaluran makanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection