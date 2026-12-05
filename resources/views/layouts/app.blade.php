<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIP-Lab')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f6fd;
            color: #263b55;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 255px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 17px;
            background: linear-gradient(180deg, #164b8c, #287bc1);
            color: white;
        }

        .brand {
            padding: 5px 12px 28px;
            border-bottom: 1px solid rgba(255,255,255,.2);
            margin-bottom: 25px;
        }

        .brand h4 {
            font-weight: 800;
            margin: 0;
        }

        .brand small {
            color: #d8eaff;
        }

        .menu-title {
            font-size: 11px;
            color: #c8e1ff;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 20px 12px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            color: #eaf4ff;
            text-decoration: none;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,.2);
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .main-content {
            margin-left: 255px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            border-radius: 15px;
            padding: 17px 23px;
            margin-bottom: 28px;
            box-shadow: 0 4px 18px rgba(34,80,130,.06);
        }

        .page-title {
            color: #164b8c;
            font-weight: 800;
        }

        .stat-card {
            background: white;
            border-radius: 17px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(34,80,130,.06);
            border: 1px solid #edf2f9;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #e5f1ff;
            color: #287bc1;
            font-size: 23px;
        }

        .stat-card h3 {
            color: #164b8c;
            font-weight: 800;
            margin-top: 18px;
        }

        .stat-card p {
            color: #8292a7;
            margin-bottom: 0;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(34,80,130,.06);
        }

        .btn-primary {
            background: #287bc1;
            border-color: #287bc1;
        }

        .btn-primary:hover {
            background: #164b8c;
            border-color: #164b8c;
        }

        .table thead th {
            background: #edf5ff;
            color: #164b8c;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand h4 {
                font-size: 14px;
            }

            .brand small,
            .menu-title,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                font-size: 21px;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }

            .topbar {
                padding: 14px;
                gap: 12px;
                flex-wrap: wrap;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <h4><i class="bi bi-pc-display"></i> SIP-Lab</h4>
            <small>Sistem Informasi Laboratorium</small>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('ruangan.index') }}"
               class="{{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                <span>Data Ruangan</span>
            </a>
        @endif

        <a href="{{ route('komputer.index') }}"
           class="{{ request()->routeIs('komputer.*') ? 'active' : '' }}">
            <i class="bi bi-pc-display-horizontal"></i>
            <span>Data Komputer</span>
        </a>

        <div class="menu-title">PENGELOLAAN</div>

        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-pulse"></i>
            <span>Laporan Kerusakan</span>
        </a>

        <a href="{{ route('pemeliharaan.index') }}"
           class="{{ request()->routeIs('pemeliharaan.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i>
            <span>Pemeliharaan</span>
        </a>

        @if(auth()->user()->role === 'admin')
            <div class="menu-title">LAPORAN</div>

            <a href="{{ route('rekap.index') }}"
               class="{{ request()->routeIs('rekap.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Rekap Laporan</span>
            </a>
        @endif

    </aside>

    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-1 fw-bold">
                    Sistem Informasi Pengelolaan Laboratorium Komputer
                </h5>
                <small class="text-secondary">
                    Selamat datang di SIP-Lab
                </small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-bold text-primary">
                        {{ auth()->user()->name }}
                    </div>

                    <small class="text-secondary">
                        {{ ucfirst(auth()->user()->role) }}
                    </small>
                </div>

                <i class="bi bi-person-circle text-primary fs-2"></i>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

        <footer class="text-center text-secondary mt-5 mb-3">
            <small>
                © {{ date('Y') }} SIP-Lab |
                Sistem Informasi Pengelolaan Laboratorium Komputer
            </small>
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
