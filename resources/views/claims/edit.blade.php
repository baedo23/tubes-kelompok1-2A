@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card-modern p-4">
            <h4 class="fw-bold mb-1">Ubah Jumlah Porsi Klaim</h4>
            <p class="text-muted small mb-4">Kode Pickup: <span class="pickup-badge">{{ $claim->pickup_code }}</span></p>

            <form action="{{ route('claims.update', $claim) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Paket Makanan</label>
                    <input type="text" class="form-control bg-light" value="{{ $claim->foodSurplus->title }}" disabled>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Jumlah Porsi Baru</label>
                    <input type="number" name="claimed_portions" class="form-control" min="1"
                           max="{{ $claim->claimed_portions + $claim->foodSurplus->remaining_portions }}"
                           value="{{ old('claimed_portions', $claim->claimed_portions) }}" required>
                </div>
                <a href="{{ route('claims.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-emerald">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection