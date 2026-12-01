@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Mitra Kuliner & Laporan Dampak CSR</h4>
        <p class="text-muted small mb-0">Monitoring pengurangan limbah pangan (SDG 2.1 & 12.3)</p>
    </div>
    <input type="text" id="tableSearch" class="form-control form-control-sm" style="max-width: 260px;" placeholder="Cari mitra atau alamat...">
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-modern p-3 d-flex align-items-center gap-3">
            <div class="metric-icon badge-soft-success"><i class="bi bi-shop"></i></div>
            <div>
                <div class="text-muted small">Total Mitra Aktif</div>
                <h4 class="fw-bold mb-0">{{ $merchants->count() }} Mitra</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-3 d-flex align-items-center gap-3">
            <div class="metric-icon badge-soft-info"><i class="bi bi-box2-heart"></i></div>
            <div>
                <div class="text-muted small">Porsi Terselamatkan</div>
                <h4 class="fw-bold mb-0">{{ number_format($totalPortions) }} Porsi</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-3 d-flex align-items-center gap-3">
            <div class="metric-icon badge-soft-warning"><i class="bi bi-recycle"></i></div>
            <div>
                <div class="text-muted small">Limbah Pangan Dicegah</div>
                <h4 class="fw-bold mb-0">{{ number_format($totalWasteKg, 2) }} Kg</h4>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table table-modern mb-0" id="dataTable">
            <thead>
                <tr>
                    <th>Nama Mitra & Alamat</th>
                    <th>Kategori</th>
                    <th>Kontak PIC</th>
                    <th>Dampak CSR</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($merchants as $m)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $m->business_name }}</div>
                        <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $m->address }}</small>
                    </td>
                    <td><span class="badge badge-soft-slate text-uppercase">{{ str_replace('_', ' ', $m->category) }}</span></td>
                    <td>
                        <div>{{ $m->user->name }}</div>
                        <small class="text-muted">{{ $m->user->phone }}</small>
                    </td>
                    <td>
                        <span class="badge badge-soft-info">{{ $m->saved_portions }} Porsi</span>
                        <span class="badge badge-soft-success">{{ $m->saved_waste_kg }} Kg</span>
                    </td>
                    <td>
                        @if($m->is_verified)
                            <span class="badge badge-soft-success"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span>
                        @else
                            <span class="badge badge-soft-warning">Menunggu Verifikasi</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('merchants.verify', $m) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $m->is_verified ? 'btn-outline-secondary' : 'btn-emerald' }}">
                                {{ $m->is_verified ? 'Cabut' : 'Verifikasi' }}
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('merchants.edit', $m) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('merchants.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mitra ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data mitra terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection