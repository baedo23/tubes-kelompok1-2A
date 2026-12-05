@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card-modern p-4">
            <h4 class="fw-bold mb-3">Profil Lembaga Penerima Manfaat</h4>
            <form action="{{ route('recipients.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Panti Asuhan / Komunitas</label>
                    <input type="text" name="organization_name" class="form-control" value="{{ old('organization_name') }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Jenis Lembaga</label>
                        <select name="organization_type" class="form-select" required>
                            <option value="panti_asuhan">Panti Asuhan</option>
                            <option value="komunitas_sosial">Komunitas Sosial</option>
                            <option value="rumah_singgah">Rumah Singgah</option>
                            <option value="dapur_umum">Dapur Umum</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Jumlah Penerima Manfaat (Jiwa)</label>
                        <input type="number" name="beneficiary_count" class="form-control" min="1" value="{{ old('beneficiary_count', 25) }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Lengkap Lembaga</label>
                    <textarea name="address" rows="3" class="form-control" required>{{ old('address') }}</textarea>
                </div>
                <button type="submit" class="btn btn-emerald">Simpan Profil Lembaga</button>
            </form>
        </div>
    </div>
</div>
@endsection