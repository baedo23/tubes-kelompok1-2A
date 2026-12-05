<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodSave — Penyelamatan Surplus Pangan (SDG 2)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-modern sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('food-surpluses.index') }}">
                <span class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></span>
                <span>FoodSave <span class="badge badge-soft-success small ms-1">SDG 2</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                @auth
                <ul class="navbar-nav mx-auto gap-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-pill-custom {{ request()->routeIs('food-surpluses.*') ? 'active' : '' }}"
                           href="{{ route('food-surpluses.index') }}">
                            <i class="bi bi-bag-heart me-1"></i> Katalog Surplus
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-pill-custom {{ request()->routeIs('claims.*') ? 'active' : '' }}"
                           href="{{ route('claims.index') }}">
                            <i class="bi bi-ticket-perforated me-1"></i> Transaksi Klaim
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-pill-custom {{ request()->routeIs('distributions.*') ? 'active' : '' }}"
                           href="{{ route('distributions.index') }}">
                            <i class="bi bi-truck me-1"></i> Penyaluran
                        </a>
                    </li>
                    @if(in_array(auth()->user()->role, ['admin', 'merchant']))
                    <li class="nav-item">
                        <a class="nav-link nav-pill-custom {{ request()->routeIs('merchants.*') ? 'active' : '' }}"
                           href="{{ route('merchants.index') }}">
                            <i class="bi bi-shop me-1"></i> Mitra & CSR
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role, ['admin', 'recipient']))
                    <li class="nav-item">
                        <a class="nav-link nav-pill-custom {{ request()->routeIs('recipients.*') ? 'active' : '' }}"
                           href="{{ route('recipients.index') }}">
                            <i class="bi bi-people me-1"></i> Lembaga Penerima
                        </a>
                    </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-semibold small lh-1">{{ auth()->user()->name }}</div>
                        <span class="badge badge-soft-slate text-uppercase mt-1" style="font-size: 0.68rem;">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-auto-dismiss border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between">
                <div><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi Kesalahan:</div>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>