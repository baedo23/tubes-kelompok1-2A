@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Katalog Surplus Makanan Layak Konsumsi</h4>
        <p class="text-muted small mb-0">Selamatkan stok makanan berlebih sebelum batas waktu kedaluwarsa</p>
    </div>

    <div class="d-flex gap-2">
        @if(auth()->user()->role !== 'merchant')
        <form method="GET">
            <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kategori Mitra</option>
                <option value="restoran" {{ $category === 'restoran' ? 'selected' : '' }}>Restoran</option>
                <option value="toko_roti" {{ $category === 'toko_roti' ? 'selected' : '' }}>Toko Roti</option>
                <option value="katering" {{ $category === 'katering' ? 'selected' : '' }}>Katering</option>
                <option value="hotel" {{ $category === 'hotel' ? 'selected' : '' }}>Hotel</option>
            </select>
        </form>
        @else
        <a href="{{ route('food-surpluses.create') }}" class="btn btn-emerald btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Posting Surplus Baru
        </a>
        @endif
    </div>
</div>

<div class="row g-4">
    @forelse($surpluses as $item)
    <div class="col-md-6 col-lg-4">
        <div class="card-modern card-hover p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <span class="badge badge-soft-success"><i class="bi bi-shop me-1"></i>{{ $item->merchant->business_name }}</span>
                <span class="badge {{ $item->expired_at->isPast() ? 'badge-soft-danger' : 'badge-soft-warning' }}">
                    <i class="bi bi-clock"></i> {{ $item->expired_at->format('d M, H:i') }}
                </span>
            </div>

            <h5 class="fw-bold mt-1">{{ $item->title }}</h5>
            <p class="text-muted small flex-grow-1">{{ $item->description ?? 'Makanan siap disalurkan dalam kemasan higienis.' }}</p>

            <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Sisa Kuota Tersedia</span>
                    <span class="fw-bold">{{ $item->remaining_portions }} / {{ $item->initial_portions }} porsi</span>
                </div>
                <div class="progress" style="height: 7px; border-radius: 99px;">
                    <div class="progress-bar bg-success" @style(['width' => $item->quota_percentage . '%'])></div>
                </div>
            </div>

            <div class="bg-light rounded-3 p-2 small mb-3">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Berat / Porsi:</span>
                    <strong>{{ $item->weight_per_portion }}g ({{ round(($item->remaining_portions * $item->weight_per_portion)/1000, 2) }} kg total)</strong>
                </div>
                <div class="text-muted text-truncate mt-1"><i class="bi bi-geo-alt"></i> {{ $item->merchant->address }}</div>
            </div>

            @if(auth()->user()->role === 'recipient')
                <a href="{{ route('claims.create', ['surplus_id' => $item->id]) }}" class="btn btn-emerald w-100">
                    <i class="bi bi-bag-check me-1"></i> Klaim Porsi Makanan
                </a>
            @elseif(auth()->user()->role === 'merchant')
                <div class="d-flex gap-2">
                    <a href="{{ route('food-surpluses.edit', $item) }}" class="btn btn-outline-primary btn-sm w-50">Edit</a>
                    <form action="{{ route('food-surpluses.destroy', $item) }}" method="POST" class="w-50" onsubmit="return confirm('Hapus katalog ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Hapus</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card-modern p-5 text-center text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            Belum ada surplus makanan aktif yang tersedia saat ini.
        </div>
    </div>
    @endforelse
</div>
@endsection