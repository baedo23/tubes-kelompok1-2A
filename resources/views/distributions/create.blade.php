@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-modern p-4">
            <h4 class="fw-bold mb-1">Catat Penyaluran Makanan</h4>
            <p class="text-muted small mb-4">Pilih kode pickup yang sudah disetujui untuk mencatat berita acara serah terima</p>

            @if($pendingClaims->isEmpty())
                <div class="alert alert-warning border-0 rounded-3">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Belum ada transaksi klaim berstatus <strong>Siap Dijemput</strong> yang perlu disalurkan.
                </div>
                <a href="{{ route('distributions.index') }}" class="btn btn-light">Kembali</a>
            @else
                <form action="{{ route('distributions.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih Transaksi Klaim (Kode Pickup)</label>
                        <select name="claim_id" class="form-select" required>
                            <option value="">-- Pilih Kode Pickup --</option>
                            @foreach($pendingClaims as $c)
                                <option value="{{ $c->id }}" {{ (string)$selectedClaimId === (string)$c->id ? 'selected' : '' }}>
                                    [{{ $c->pickup_code }}] {{ $c->foodSurplus->title }} — {{ $c->recipient->organization_name }} ({{ $c->claimed_portions }} porsi)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">Nama Petugas / Relawan Penjemput</label>
                            <input type="text" name="courier_name" class="form-control" value="{{ old('courier_name') }}" placeholder="Contoh: Ahmad Fauzi" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">Jumlah Porsi Diterima</label>
                            <input type="number" name="portions_delivered" class="form-control" min="1" value="{{ old('portions_delivered', 5) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">Waktu Serah Terima</label>
                            <input type="datetime-local" name="distributed_at" class="form-control" value="{{ old('distributed_at', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">Status Penyaluran</label>
                            <select name="status" class="form-select" required>
                                <option value="delivered">Selesai Tersalurkan (Delivered)</option>
                                <option value="scheduled">Dijadwalkan (Scheduled)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Foto Bukti Serah Terima (Opsional, Maks 2MB)</label>
                        <input type="file" id="proof_photo" name="proof_photo" class="form-control" accept="image/*">
                        <img id="photoPreview" class="img-thumbnail mt-2 d-none" style="max-height: 150px;" alt="Preview">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Catatan Lapangan</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Keterangan kondisi makanan saat diterima...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('distributions.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-emerald">Simpan Berita Acara</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection