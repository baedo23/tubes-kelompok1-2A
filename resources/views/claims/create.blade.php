@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-modern p-4">
            <h4 class="fw-bold mb-1">Formulir Klaim Surplus Makanan</h4>
            <p class="text-muted small mb-4">Penerima: <strong>{{ $recipient->organization_name }}</strong></p>

            <form action="{{ route('claims.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Pilih Paket Makanan Tersedia</label>
                    <select name="food_surplus_id" class="form-select" required>
                        <option value="">-- Pilih Katalog Surplus --</option>
                        @foreach($surpluses as $s)
                            <option value="{{ $s->id }}" {{ (string)$selectedSurplusId === (string)$s->id ? 'selected' : '' }}>
                                {{ $s->title }} — {{ $s->merchant->business_name }} (Sisa: {{ $s->remaining_portions }} porsi)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Jumlah Porsi yang Diklaim</label>
                    <input type="number" name="claimed_portions" class="form-control" min="1" value="{{ old('claimed_portions', 5) }}" required>
                </div>
                <a href="{{ route('claims.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-emerald">Konfirmasi Klaim</button>
            </form>
        </div>
    </div>
</div>
@endsection