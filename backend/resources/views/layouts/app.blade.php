<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Sistem Permintaan') | Diskominfo</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    @stack('gaya')
</head>
<body class="bg-light">
@auth
<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Permintaan Aplikasi</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('permintaan.index') }}">Daftar Permintaan</a>
                </li>\

                @if (auth()->user()->peran === 'admin')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Data Master</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('master.pengguna.index') }}">Pengguna</a></li>
                        <li><a class="dropdown-item" href="{{ route('master.perangkat.index') }}">Perangkat Daerah</a></li>
                    </ul>
                </li>
                @endif

            </ul>
            <span class="navbar-text me-md-3">
                {{ auth()->user()->name }} ({{ auth()->user()->peran }})
            </span>
            <form method="POST" action="{{ route('logout') }}" class="d-flex">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm mt-2 mt-md-0">Keluar</button>
            </form>
        </div>
    </div>
</nav>
@endauth

<main class="container py-4">
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @if (session('galat'))
        <div class="alert alert-danger">{{ session('galat') }}</div>
    @endif
    @yield('isi')
</main>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('skrip')
</body>
</html>