<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK Wisata Jabar')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .container-main { flex: 1; padding: 2rem 0; }
        nav { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">SPK Wisata Jabar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Dashboard</a></li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Manajemen Data</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('criteria.index') }}">Kriteria</a></li>
                        <li><a class="dropdown-item" href="{{ route('alternatives.index') }}">Alternatif Wisata</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Penilaian & Proses</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('ahp.edit') }}">1. Input Matriks AHP</a></li>
                        <li><a class="dropdown-item" href="{{ route('saw.edit') }}">2. Input Nilai SAW</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('calc.ahp') }}" method="POST" class="px-2">@csrf
                                <button type="submit" class="dropdown-item">3. Proses Hitung AHP</button>
                            </form>
                        </li>
                        <li>
                            <form action="{{ route('calc.saw') }}" method="POST" class="px-2">@csrf
                                <button type="submit" class="dropdown-item">4. Proses Hitung SAW</button>
                            </form>
                        </li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Export</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('export.pdf') }}">PDF</a></li>
                        <li><a class="dropdown-item" href="{{ route('export.excel') }}">Excel</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-main">
    <div class="container">
        @yield('content')
    </div>
</div>

<footer class="bg-light py-3 text-center border-top">
    <p class="text-muted mb-0">&copy; 2026 SPK Wisata Jabar - Sistem Pendukung Keputusan</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>