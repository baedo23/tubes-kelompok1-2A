@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-modern p-4">
            <h4 class="fw-bold mb-1">Posting Surplus Makanan Baru</h4>
            <p class="text-muted small mb-4">Estimasi total penyelamatan limbah: <strong id="totalKgPreview" class="text-success">0.00 Kg</strong></p>

            <form action="{{ route('food-surpluses.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Makanan / Paket</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Paket Roti Manis Sore" value="{{ old('title') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi & Keterangan Kemasan</label>
                    <textarea name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Jumlah Porsi Tersedia</label>
                        <input type="number" id="initial_portions" name="initial_portions" class="form-control" min="1" value="{{ old('initial_portions', 10) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Berat per Porsi (Gram)</label>
                        <input type="number" id="weight_per_portion" name="weight_per_portion" class="form-control" min="50" value="{{ old('weight_per_portion', 250) }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Batas Waktu Layak Konsumsi</label>
                    <input type="datetime-local" name="expired_at" class="form-control" value="{{ old('expired_at') }}" required>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('food-surpluses.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-emerald">Publikasikan Katalog</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection