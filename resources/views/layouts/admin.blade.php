<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin - Meubel Hidayah</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7B5A3C;
            --primary-dark: #5C3D2E;
            --primary-light: #A67C5B;
            --accent: #C8956C;
            --gold: #D4A76A;
            --cream: #FDF6EE;
            --warm-bg: #F9F3ED;
            --warm-bg-dark: #F0E6DA;
            --text-dark: #2D2319;
            --text-body: #5A4A3F;
            --text-muted: #8C7B6E;
            --border-warm: #E8DDD2;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--warm-bg);
            color: var(--text-body);
            overflow-x: hidden;
            -webkit-tap-highlight-color: transparent;
        }

        .sidebar {
            width: 220px;
            background: linear-gradient(180deg, #5C3D2E 0%, #7B5A3C 100%);
            height: 100vh;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            box-shadow: 4px 0 20px rgba(92, 61, 46, 0.15);
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .main-content {
            margin-left: 220px;
            min-height: 100vh;
            min-height: 100dvh;
            transition: margin-left 0.3s ease;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1040;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .top-navbar {
                padding: 0 16px !important;
            }
        }

        .nav-link {
            color: rgba(255,255,255,0.7);
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1));
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .nav-link i {
            font-size: 1.2rem;
        }

        .top-navbar {
            height: 70px;
            background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(253,246,238,0.95));
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-warm);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(123, 90, 60, 0.05);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(123, 90, 60, 0.25);
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(123, 90, 60, 0.35);
        }

        .card {
            border: 1px solid var(--border-warm) !important;
            transition: all 0.3s;
        }

        .card:hover {
            box-shadow: 0 6px 24px rgba(123, 90, 60, 0.12);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 149, 108, 0.15);
        }

        .badge-notif {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #E53935;
            color: white;
            font-size: 0.65rem;
            min-width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <!-- Backdrop for mobile sidebar -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleAdminSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3" id="adminSidebar">
        <a href="{{ route('home') }}" class="text-decoration-none mb-4 mt-1 d-flex align-items-center gap-2 text-white">
            <div style="width: 32px; height: 32px; flex-shrink: 0; background: linear-gradient(135deg, var(--gold), var(--accent)); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-house-door-fill"></i>
            </div>
            <span class="fw-bold" style="font-size: 1rem; white-space: nowrap;">MEUBEL HIDAYAH</span>
        </a>

        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    Ringkasan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    Kategori
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pesan.index') }}" class="nav-link {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}" style="position: relative;">
                    <i class="bi bi-envelope"></i>
                    Pesan Masuk
                    @php $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="badge-notif">{{ $unreadCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pesanan.index') }}" class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}" style="position: relative;">
                    <i class="bi bi-bag-check"></i>
                    Pesanan
                    @php $pendingOrders = \App\Models\Order::where('status', 'pending')->count(); @endphp
                    @if($pendingOrders > 0)
                        <span class="badge-notif">{{ $pendingOrders }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pengguna.index') }}" class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Pengguna
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pengaturan.index') }}" class="nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    Pengaturan
                </a>
            </li>
        </ul>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto pt-4" style="border-top: 1px solid rgba(255,255,255,0.15);">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start" style="color: rgba(255,180,180,0.9);">
                <i class="bi bi-box-arrow-right"></i>
                Keluar
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm d-lg-none border-0 p-1 text-dark" onclick="toggleAdminSidebar()" aria-label="Toggle menu">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <h5 class="fw-bold mb-0 text-dark">Admin Panel</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="fw-medium">{{ Auth::user()->name }}</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--gold), var(--accent)); color: white; font-weight: bold;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </div>
        
        <div class="p-4 p-md-5">
            {{-- Global Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 p-3 mb-4 d-flex align-items-center gap-2 shadow-sm" style="background: #E8F5E9; color: #2E7D32;" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span class="fw-medium">{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 p-3 mb-4 d-flex align-items-center gap-2 shadow-sm" style="background: #FFF0F0; color: #E53935;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span class="fw-medium">{{ session('error') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleAdminSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
            document.getElementById('sidebarBackdrop').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>
