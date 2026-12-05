@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Lembaga Penerima Manfaat</h4>
        <p class="text-muted small mb-0">Daftar panti asuhan, rumah singgah, dan komunitas terverifikasi</p>
    </div>
    <input type="text" id="tableSearch" class="form-control form-control-sm" style="max-width: 260px;" placeholder="Cari nama lembaga...">
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table table-modern mb-0" id="dataTable">
            <thead>
                <tr>
                    <th>Nama Lembaga & Alamat</th>
                    <th>Jenis Lembaga</th>
                    <th>Kapasitas Penerima</th>
                    <th>Total Porsi Diterima</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recipients as $r)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $r->organization_name }}</div>
                        <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $r->address }}</small>
                    </td>
                    <td><span class="badge badge-soft-slate text-uppercase">{{ str_replace('_', ' ', $r->organization_type) }}</span></td>
                    <td><strong>{{ $r->beneficiary_count }}</strong> Jiwa</td>
                    <td><span class="badge badge-soft-info">{{ $r->total_received_portions }} Porsi</span></td>
                    <td>
                        @if($r->is_verified)
                            <span class="badge badge-soft-success"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span>
                        @else
                            <span class="badge badge-soft-warning">Menunggu Verifikasi</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('recipients.verify', $r) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $r->is_verified ? 'btn-outline-secondary' : 'btn-emerald' }}">
                                {{ $r->is_verified ? 'Cabut' : 'Verifikasi' }}
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('recipients.edit', $r) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('recipients.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data lembaga ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data lembaga penerima.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection