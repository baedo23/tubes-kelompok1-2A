@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-modern p-4">
            <h4 class="fw-bold mb-1">Edit Data Penyaluran</h4>
            <p class="text-muted small mb-4">Kode Klaim: <span class="pickup-badge">{{ $distribution->claim->pickup_code }}</span></p>

            <form action="{{ route('distributions.update', $distribution) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Nama Petugas / Kurir</label>
                        <input type="text" name="courier_name" class="form-control" value="{{ old('courier_name', $distribution->courier_name) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Jumlah Porsi Tersalurkan</label>
                        <input type="number" name="portions_delivered" class="form-control" min="1" value="{{ old('portions_delivered', $distribution->portions_delivered) }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Waktu Serah Terima</label>
                        <input type="datetime-local" name="distributed_at" class="form-control"
                               value="{{ old('distributed_at', $distribution->distributed_at->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="delivered" {{ $distribution->status === 'delivered' ? 'selected' : '' }}>Tersalurkan (Delivered)</option>
                            <option value="scheduled" {{ $distribution->status === 'scheduled' ? 'selected' : '' }}>Dijadwalkan (Scheduled)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ganti Foto Bukti (Opsional)</label>
                    <input type="file" id="proof_photo" name="proof_photo" class="form-control" accept="image/*">
                    <img id="photoPreview" class="img-thumbnail mt-2 d-none" style="max-height: 150px;" alt="Preview">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Catatan Lapangan</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes', $distribution->notes) }}</textarea>
                </div>
                <a href="{{ route('distributions.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-emerald">Perbarui Data</button>
            </form>
        </div>
    </div>
</div>
@endsection