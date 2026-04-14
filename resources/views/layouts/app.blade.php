<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Kos - Temukan Hunian Impianmu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: #fdfdfd;
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #eee;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .nav-link-custom {
            color: #555 !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: 0.3s;
        }

        .nav-link-custom:hover {
            color: #0d6efd !important;
        }

        /* Fix Mobile Menu */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: white;
                padding: 1rem;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                margin-top: 1rem;
            }

            .ms-auto {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .nav-link-custom {
                width: 100%;
                padding: 10px 0;
                border-bottom: 1px solid #f8f9fa;
            }

            .btn-sm {
                width: 100%;
                margin-top: 10px;
                margin-left: 0 !important;
            }
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(13, 110, 253, 0.8), rgba(13, 110, 253, 0.8)),
                url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            color: white;
            border-radius: 0 0 50px 50px;
        }

        /* Kos Card */
        .card-kos {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .card-kos:hover {
            transform: translateY(-10px);
        }

        .badge-tipe {
            position: absolute;
            top: 15px;
            left: 15px;
        }

        .price-tag {
            color: #0d6efd;
            font-weight: 600;
            font-size: 1.1rem;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
        }
    </style>
    @stack('styles')
</head>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <i class="bi bi-house-door-fill text-primary me-2"></i>
            <span>Sewa<span class="text-primary">Kos</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="bi bi-list fs-1 text-dark"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto align-items-center">
                @auth
                @if(Auth::user()->role == 'penjual')
                <a href="{{ route('penjual.dashboard') }}" class="nav-link-custom text-decoration-none">Dashboard</a>
                <a href="{{ route('penjual.pesanan') }}" class="nav-link-custom text-decoration-none">Pesanan</a>
                @elseif(Auth::user()->role == 'pembeli')
                <a href="{{ route('penyewa.dashboard') }}" class="nav-link-custom text-decoration-none">Dashboard Saya</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="d-inline w-100 pt-3 border-top border-lg-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-4 ms-lg-3"
                        onclick="return confirm('Yakin ingin keluar?')">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
                @endauth

                @guest
                <a href="{{ route('login') }}" class="nav-link-custom text-decoration-none">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-pill px-4 ms-lg-2">
                    Daftar Sekarang
                </a>
                @endguest
            </div>
        </div>
    </div>
</nav>

<div class="main-content">
    @if(request()->is('penjual*') || request()->is('penyewa*'))
    {{-- Jika di halaman dashboard, gunakan container dengan padding atas --}}
    <div class="container py-4">
        @yield('content')
    </div>
    @else
    {{-- Jika di halaman Home, biarkan konten penuh (biar Hero Section mepet ke atas) --}}
    @yield('content')
    @endif
</div>

<footer class="bg-white py-4 mt-5 border-top">
    <div class="container text-center">
        <p class="text-muted mb-0">&copy; 2026 SewaKos. All rights reserved.</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</footer>