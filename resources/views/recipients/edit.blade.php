@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-modern p-4">
            <h4 class="fw-bold mb-3">Edit Profil Lembaga Penerima</h4>
            <form action="{{ route('recipients.update', $recipient) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lembaga</label>
                    <input type="text" name="organization_name" class="form-control" value="{{ old('organization_name', $recipient->organization_name) }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Jenis Lembaga</label>
                        <select name="organization_type" class="form-select" required>
                            @foreach(['panti_asuhan' => 'Panti Asuhan', 'komunitas_sosial' => 'Komunitas Sosial', 'rumah_singgah' => 'Rumah Singgah', 'dapur_umum' => 'Dapur Umum'] as $val => $label)
                                <option value="{{ $val }}" {{ $recipient->organization_type === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Jumlah Penerima Manfaat</label>
                        <input type="number" name="beneficiary_count" class="form-control" min="1" value="{{ old('beneficiary_count', $recipient->beneficiary_count) }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Lengkap</label>
                    <textarea name="address" rows="3" class="form-control" required>{{ old('address', $recipient->address) }}</textarea>
                </div>
                <a href="{{ route('recipients.index') }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-emerald">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection