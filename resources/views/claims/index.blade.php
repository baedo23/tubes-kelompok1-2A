@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Transaksi Klaim Kuota Makanan</h4>
        <p class="text-muted small mb-0">Gunakan Kode Pickup saat melakukan penjemputan di lokasi mitra</p>
    </div>
    <div class="d-flex gap-2">
        <input type="text" id="tableSearch" class="form-control form-control-sm" style="max-width: 220px;" placeholder="Cari kode pickup...">
        @if(auth()->user()->role === 'recipient')
        <a href="{{ route('claims.create') }}" class="btn btn-emerald btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Buat Klaim Baru
        </a>
        @endif
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table table-modern mb-0" id="dataTable">
            <thead>
                <tr>
                    <th>Kode Pickup</th>
                    <th>Paket Makanan & Mitra</th>
                    <th>Lembaga Penerima</th>
                    <th>Jumlah Klaim</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($claims as $claim)
                <tr>
                    <td><span class="pickup-badge">{{ $claim->pickup_code }}</span></td>
                    <td>
                        <div class="fw-bold">{{ $claim->foodSurplus->title }}</div>
                        <small class="text-muted">{{ $claim->foodSurplus->merchant->business_name }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $claim->recipient->organization_name }}</div>
                        <small class="text-muted">{{ $claim->recipient->user->phone }}</small>
                    </td>
                    <td>
                        <strong>{{ $claim->claimed_portions }} Porsi</strong>
                        <div class="small text-muted">({{ round(($claim->claimed_portions * $claim->foodSurplus->weight_per_portion)/1000, 2) }} Kg)</div>
                    </td>
                    <td>
                        @if($claim->status === 'approved')
                            <span class="badge badge-soft-warning">Siap Dijemput</span>
                        @elseif($claim->status === 'picked_up')
                            <span class="badge badge-soft-success">Sudah Disalurkan</span>
                        @else
                            <span class="badge badge-soft-danger">Dibatalkan</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        @if($claim->status === 'approved')
                            <a href="{{ route('distributions.create', ['claim_id' => $claim->id]) }}" class="btn btn-emerald btn-sm">
                                <i class="bi bi-truck"></i> Catat Penyaluran
                            </a>
                            <a href="{{ route('claims.edit', $claim) }}" class="btn btn-outline-primary btn-sm">Ubah Porsi</a>
                            <form action="{{ route('claims.destroy', $claim) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan klaim ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @else
                            <span class="text-muted small">Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi klaim makanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection