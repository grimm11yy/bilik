<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bilik') · Bilik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/bilik.css') }}" rel="stylesheet">
</head>
<body>
@php
    $isPemilik = Auth::guard('pemilik')->check();
    $isPenyewa = Auth::guard('penyewa')->check();
    $pengguna = $isPemilik ? Auth::guard('pemilik')->user() : Auth::guard('penyewa')->user();
@endphp

<nav class="navbar navbar-expand-lg navbar-dark navbar-wood mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ $pengguna ? route('dashboard') : route('beranda') }}">
            <i class="bi bi-house-door-fill"></i> Bilik
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                @if ($pengguna)
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                @endif
                @if ($isPemilik)
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('kamar.*') ? 'active' : '' }}" href="{{ route('kamar.index') }}">Kamar</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('fasilitas.*') ? 'active' : '' }}" href="{{ route('fasilitas.index') }}">Fasilitas</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyewa.*') ? 'active' : '' }}" href="{{ route('penyewa.index') }}">Penyewa</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyewaan.*') ? 'active' : '' }}" href="{{ route('penyewaan.index') }}">Penyewaan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}" href="{{ route('pembayaran.index') }}">Pembayaran</a></li>
                @elseif ($isPenyewa)
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyewaan.create') ? 'active' : '' }}" href="{{ route('penyewaan.create') }}">Ajukan Sewa</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyewaan.index', 'penyewaan.show') ? 'active' : '' }}" href="{{ route('penyewaan.index') }}">Penyewaan Saya</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('beranda') }}">Kamar Tersedia</a></li>
                @endif
            </ul>

            <ul class="navbar-nav">
                @if ($pengguna)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ $pengguna->namaLengkap }}
                            <span class="badge bg-light text-primary">{{ $isPemilik ? 'Pemilik' : 'Penyewa' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if ($isPenyewa)
                                <li><a class="dropdown-item" href="{{ route('profil.edit') }}"><i class="bi bi-pencil-square"></i> Profil Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer-bilik text-center py-3">
    © {{ date('Y') }} Bilik · Sistem Informasi Penyewaan Kos
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
