<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPBU App 🚗💨</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar style */
        .navbar {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease-in-out;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: 0.3s;
        }

        .navbar-brand:hover {
            color: #ffc107 !important;
            transform: scale(1.05);
        }

        .nav-link {
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffc107 !important;
        }

        /* Container fade-in */
        .container {
            animation: fadeIn 0.7s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Footer */
        footer {
            background-color: #212529;
            color: #bbb;
            text-align: center;
            padding: 15px;
            margin-top: 50px;
            font-size: 0.9rem;
        }

        footer a {
            color: #ffc107;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    {{-- 🌐 Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">🚗 SPBU App</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item mx-1">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active fw-bold text-warning' : '' }}" href="/dashboard">
                            📊 Dashboard
                        </a>
                    </li>

                    <li class="nav-item mx-1">
                        <a class="nav-link {{ request()->is('stok*') ? 'active fw-bold text-warning' : '' }}" href="{{ route('stok.index') }}">
                            ⛽ Stok Bensin
                        </a>
                    </li>

                    <li class="nav-item mx-1">
                        <a class="nav-link {{ request()->is('jadwal-tanki*') ? 'active fw-bold text-warning' : '' }}" href="{{ route('jadwal-tanki.index') }}">
                            🚛 Jadwal Tangki
                        </a>
                    </li>

                    <li class="nav-item mx-1">
                        <a class="nav-link {{ request()->is('report*') ? 'active fw-bold text-warning' : '' }}"
                            href="{{ route('report.index') }}">
                            📊 Report
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- 🧩 Konten --}}
    <div class="container py-4">
        @yield('content')
    </div>

    {{-- ⚙️ Footer --}}
    <footer>
        © {{ date('Y') }} SPBU App — Made with by <a href="#">FADHIL</a>
    </footer>

    {{-- Script --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>