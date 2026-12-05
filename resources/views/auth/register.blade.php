@extends('layouts.app')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6">
        <div class="card-modern p-4 p-md-5">
            <h4 class="fw-bold mb-1">Registrasi Akun FoodSave</h4>
            <p class="text-muted small mb-4">Bergabung sebagai mitra kuliner atau lembaga penerima manfaat</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Penanggung Jawab</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">No. WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Peran Pengguna</label>
                    <select name="role" class="form-select" required>
                        <option value="recipient">Penerima Manfaat (Panti Asuhan / Komunitas)</option>
                        <option value="merchant">Mitra Donatur (Restoran / Toko Roti / Katering)</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Ulangi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-emerald w-100 py-2">Daftar Sekarang</button>
            </form>
        </div>
    </div>
</div>
@endsection