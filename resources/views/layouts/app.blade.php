<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perpustakaan Digital') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: #334155;
            --bg-card: #1e293b;
            --bg-hover: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --accent-primary: #14b8a6;
            --accent-secondary: #0d9488;
            --accent-hover: #0f766e;
            --accent-light: rgba(20, 184, 166, 0.1);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --border-color: #334155;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.3);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            background-color: var(--bg-primary) !important;
            color: var(--text-primary) !important;
            line-height: 1.6;
        }
        
        /* ─── SIDEBAR LAYOUT: header fixed, menu scrollable ─── */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);
            border-right: 1px solid var(--border-color);
            position: fixed;
            left: 0; top: 0;
            width: 240px;
            overflow: hidden;
            z-index: 1050;
            transition: left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }
        /* Brand + avatar — always visible */
        .sidebar-header {
            flex-shrink: 0;
            padding: 16px 12px 0;
        }
        /* Scrollable nav ONLY */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0 12px 8px;
            -webkit-overflow-scrolling: touch;
        }
        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.13);
            border-radius: 3px;
        }
        /* Footer copyright */
        .sidebar-footer {
            flex-shrink: 0;
            padding: 8px 12px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        
        .main-content {
            margin-left: 240px;
            padding: 24px;
            min-height: 100vh;
        }
        
        .nav-link {
            color: var(--text-secondary) !important;
            transition: var(--transition);
            border-radius: 8px;
            padding: 12px 16px;
            margin: 4px 0;
            display: flex;
            align-items: center;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .nav-link:hover {
            color: var(--text-primary) !important;
            background: var(--bg-hover) !important;
            transform: translateX(4px);
        }
        
        .nav-link.active {
            color: var(--accent-primary) !important;
            background: var(--accent-light) !important;
            border-left: 3px solid var(--accent-primary);
        }
        
        .nav-link i { width: 20px; margin-right: 12px; font-size: 1.1rem; }
        
        .card {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 12px !important;
            box-shadow: var(--shadow-md) !important;
            transition: var(--transition);
            color: var(--text-primary) !important;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg) !important;
            border-color: var(--accent-primary) !important;
        }
        
        .card-header {
            background: var(--bg-secondary) !important;
            border-bottom: 1px solid var(--border-color) !important;
            padding: 16px 20px;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .card-body { padding: 20px; }
        
        .stat-card {
            background: linear-gradient(135deg, var(--accent-secondary) 0%, var(--accent-primary) 100%) !important;
            color: white !important;
            border: none !important;
        }
        
        .btn {
            transition: var(--transition);
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 20px;
        }
        
        .btn-primary {
            background: var(--accent-primary) !important;
            border-color: var(--accent-primary) !important;
            color: white !important;
        }
        
        .btn-primary:hover {
            background: var(--accent-secondary) !important;
            border-color: var(--accent-secondary) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3) !important;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, var(--accent-secondary) 0%, var(--accent-primary) 100%) !important;
            border: none !important;
            color: white !important;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3) !important;
        }
        
        .btn-success { background: var(--success) !important; border-color: var(--success) !important; }
        .btn-success:hover { background: #059669 !important; border-color: #059669 !important; }
        .btn-warning { background: var(--warning) !important; border-color: var(--warning) !important; }
        .btn-danger { background: var(--danger) !important; border-color: var(--danger) !important; }
        .btn-info { background: var(--info) !important; border-color: var(--info) !important; }
        
        .btn-outline-primary {
            color: var(--accent-primary) !important;
            border-color: var(--accent-primary) !important;
            background: transparent !important;
        }
        
        .btn-outline-primary:hover {
            background: var(--accent-primary) !important;
            border-color: var(--accent-primary) !important;
            color: white !important;
        }
        
        .btn-outline-secondary {
            color: var(--text-secondary) !important;
            border-color: var(--border-color) !important;
            background: transparent !important;
        }
        
        .btn-outline-secondary:hover {
            background: var(--bg-hover) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }
        
        .form-control, .form-select {
            background: var(--bg-tertiary) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            border-radius: 8px;
            padding: 10px 14px;
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            background: var(--bg-tertiary) !important;
            border-color: var(--accent-primary) !important;
            color: var(--text-primary) !important;
            box-shadow: 0 0 0 3px var(--accent-light) !important;
        }
        
        .form-control::placeholder { color: var(--text-muted) !important; }
        
        .input-group-text {
            background: var(--bg-tertiary) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-secondary) !important;
        }
        
        .table { color: var(--text-primary) !important; }
        
        .table thead th {
            background: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
            color: var(--text-secondary) !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }
        
        .table tbody td {
            border-color: var(--border-color) !important;
            padding: 16px;
        }
        
        .table tbody tr { transition: var(--transition); }
        .table tbody tr:hover { background: var(--bg-hover) !important; }
        
        .badge { font-weight: 500; padding: 6px 12px; border-radius: 6px; }
        
        .bg-primary { background: var(--accent-primary) !important; }
        .bg-success { background: var(--success) !important; }
        .bg-warning { background: var(--warning) !important; color: #000 !important; }
        .bg-danger { background: var(--danger) !important; }
        .bg-info { background: var(--info) !important; }
        .bg-light { background: var(--bg-tertiary) !important; color: var(--text-primary) !important; }
        
        .alert {
            border-radius: 8px;
            border: 1px solid;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1) !important;
            border-color: var(--success) !important;
            color: #6ee7b7 !important;
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.1) !important;
            border-color: var(--danger) !important;
            color: #fca5a5 !important;
        }
        
        .alert-warning {
            background: rgba(245, 158, 11, 0.1) !important;
            border-color: var(--warning) !important;
            color: #fcd34d !important;
        }
        
        .alert-info {
            background: rgba(59, 130, 246, 0.1) !important;
            border-color: var(--info) !important;
            color: #93c5fd !important;
        }
        
        .text-muted { color: var(--text-muted) !important; }
        .text-white-50 { color: rgba(255, 255, 255, 0.5) !important; }
        .text-primary { color: var(--accent-primary) !important; }
        .text-success { color: var(--success) !important; }
        .text-warning { color: var(--warning) !important; }
        .text-danger { color: var(--danger) !important; }
        .text-info { color: var(--info) !important; }
        
        .bg-white { background: var(--bg-card) !important; }
        .border-0 { border: none !important; }
        .shadow-sm { box-shadow: var(--shadow-sm) !important; }
        .border-bottom { border-bottom: 1px solid var(--border-color) !important; }
        
        .book-card {
            transition: var(--transition);
            height: 100%;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(20, 184, 166, 0.2) !important;
        }
        
        .book-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .modal-content {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-color) !important;
        }
        
        .modal-header {
            border-bottom: 1px solid var(--border-color) !important;
        }
        
        .modal-footer {
            border-top: 1px solid var(--border-color) !important;
        }
        
        .modal-title { color: var(--text-primary) !important; }
        .btn-close { filter: invert(1); }
        
        .pagination .page-link {
            background: var(--bg-tertiary) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }
        
        .pagination .page-link:hover {
            background: var(--bg-hover) !important;
            border-color: var(--accent-primary) !important;
            color: var(--accent-primary) !important;
        }
        
        .pagination .page-item.active .page-link {
            background: var(--accent-primary) !important;
            border-color: var(--accent-primary) !important;
        }
        
        /* ─── RESPONSIVE SIDEBAR ─── */

        /* Large desktop: sidebar + content fit at 100% zoom */
        @media (min-width: 1200px) {
            .sidebar { width: 240px; }
            .main-content { margin-left: 240px; padding: 24px; }
        }

        @media (min-width: 992px) and (max-width: 1199px) {
            .sidebar { width: 220px; }
            .main-content { margin-left: 220px; padding: 20px; }
        }

        /* Tablet: sidebar hides, hamburger shows */
        @media (max-width: 991px) {
            .sidebar {
                position: fixed !important;
                left: -270px;
                top: 0;
                width: 260px !important;
                height: 100vh;
                z-index: 1050;
                transition: left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: none;
            }
            .sidebar.sidebar-open {
                left: 0;
                box-shadow: 4px 0 24px rgba(0,0,0,0.5);
            }
            .main-content {
                margin-left: 0 !important;
                padding: 16px;
            }
            .topbar-mobile {
                display: flex !important;
            }
        }

        /* Mobile */
        @media (max-width: 576px) {
            .main-content { padding: 12px; }
            .row.g-4 > [class*="col-"] { margin-bottom: 4px; }
        }

        /* Mobile topbar */
        .topbar-mobile {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .topbar-mobile .brand {
            display: flex; align-items: center; gap: 8px;
            font-weight: 700; font-size: 1rem; color: var(--text-primary);
        }

        .topbar-mobile .brand-icon {
            width: 30px; height: 30px;
            background: linear-gradient(135deg, var(--accent-secondary), var(--accent-primary));
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
        }

        .btn-hamburger {
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            padding: 6px 10px;
            cursor: pointer;
            font-size: 1.2rem;
            transition: background 0.2s;
        }
        .btn-hamburger:hover { background: var(--bg-hover); }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 1049;
            backdrop-filter: blur(2px);
        }
        .sidebar-overlay.active { display: block; }

        /* Table responsiveness */
        @media (max-width: 768px) {
            .table-responsive { font-size: 0.82rem; }
            .btn-group .btn { padding: 4px 8px; font-size: 0.78rem; }
            .card-body { padding: 14px; }
            .d-flex.gap-4 { gap: 8px !important; }
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Mobile Topbar (only visible on tablet/mobile) -->
    <div class="topbar-mobile" id="mobileTopbar">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-book-fill text-white" style="font-size:0.85rem;"></i></div>
            <span>Perpustakaan</span>
        </div>
        <button class="btn-hamburger" id="sidebarToggle" aria-label="Toggle menu">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar">

            <!-- ── HEADER: Logo + Profil (TIDAK ikut scroll) ── -->
            <div class="sidebar-header">
                <div class="text-center py-3">
                    <h4 class="text-white fw-bold mb-0" style="font-size:1.05rem;letter-spacing:-0.3px;">
                        <i class="bi bi-book-fill" style="color:var(--accent-primary);"></i> Perpustakaan
                    </h4>
                    <small class="text-white-50">Digital Library System</small>
                    <hr style="border-color:var(--border-color);opacity:0.25;" class="my-3">
                    <div class="text-white">
                        <i class="bi bi-person-circle" style="font-size:2.8rem;color:var(--accent-primary);"></i>
                        <strong class="d-block mt-1" style="font-size:0.9rem;">{{ auth()->user()->name }}</strong>
                        <span class="badge mt-1" style="background:var(--accent-primary);font-size:0.7rem;">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- ── NAV: Scrollable menu area ── -->
            <div class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin())
                        <li class="nav-item mt-2">
                            <small class="text-white-50 px-3" style="font-size:0.7rem;letter-spacing:0.06em;">KELOLA DATA</small>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}"
                               href="{{ route('buku.index') }}">
                                <i class="bi bi-book"></i> Kelola Buku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}"
                               href="{{ route('anggota.index') }}">
                                <i class="bi bi-people"></i> Kelola Anggota
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}"
                               href="{{ route('transaksi.index') }}">
                                <i class="bi bi-arrow-left-right"></i> Transaksi
                            </a>
                        </li>
                    @else
                        <li class="nav-item mt-2">
                            <small class="text-white-50 px-3" style="font-size:0.7rem;letter-spacing:0.06em;">MENU SISWA</small>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}"
                               href="{{ route('katalog.index') }}">
                                <i class="bi bi-book"></i> Katalog Buku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}"
                               href="{{ route('peminjaman.index') }}">
                                <i class="bi bi-journal-bookmark"></i> Peminjaman Saya
                            </a>
                        </li>
                    @endif

                    <li class="nav-item mt-2">
                        <small class="text-white-50 px-3" style="font-size:0.7rem;letter-spacing:0.06em;">AKUN</small>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                           href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-gear"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- ── FOOTER: copyright (tidak scroll) ── -->
            <div class="sidebar-footer">
                <small class="text-white-50" style="font-size:0.7rem;">&copy; {{ date('Y') }} Perpustakaan Digital</small>
            </div>

        </nav>

        <!-- Main Content -->
        <main class="main-content flex-fill">
            <!-- Page Heading -->
            @isset($header)
                <div class="mb-4 page-header-anim">
                    {{ $header }}
                </div>
            @endisset

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Content -->
            {{ $slot }}
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        /* ─── DASHBOARD PAGE ANIMATIONS ─── */
        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(28px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes fadeInLeft {
            from { opacity:0; transform:translateX(-28px); }
            to   { opacity:1; transform:translateX(0); }
        }
        @keyframes fadeInRight {
            from { opacity:0; transform:translateX(28px); }
            to   { opacity:1; transform:translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity:0; transform:scale(0.88); }
            to   { opacity:1; transform:scale(1); }
        }
        @keyframes slideInHeader {
            from { opacity:0; transform:translateY(-18px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes pulseGlow {
            0%,100% { box-shadow: 0 0 0 0 rgba(20,184,166,0); }
            50%      { box-shadow: 0 0 16px 4px rgba(20,184,166,0.18); }
        }

        /* page header */
        .page-header-anim {
            animation: slideInHeader 0.55s cubic-bezier(.4,0,.2,1) both;
        }
        /* stat cards row - stagger via nth-child */
        .dash-stat-row > [class*="col-"] {
            animation: scaleIn 0.5s cubic-bezier(.4,0,.2,1) both;
        }
        .dash-stat-row > [class*="col-"]:nth-child(1) { animation-delay: 0.08s; }
        .dash-stat-row > [class*="col-"]:nth-child(2) { animation-delay: 0.18s; }
        .dash-stat-row > [class*="col-"]:nth-child(3) { animation-delay: 0.28s; }
        .dash-stat-row > [class*="col-"]:nth-child(4) { animation-delay: 0.38s; }

        /* secondary stat row */
        .dash-sec-row > [class*="col-"] {
            animation: fadeInUp 0.5s cubic-bezier(.4,0,.2,1) both;
        }
        .dash-sec-row > [class*="col-"]:nth-child(1) { animation-delay: 0.20s; }
        .dash-sec-row > [class*="col-"]:nth-child(2) { animation-delay: 0.28s; }
        .dash-sec-row > [class*="col-"]:nth-child(3) { animation-delay: 0.36s; }
        .dash-sec-row > [class*="col-"]:nth-child(4) { animation-delay: 0.44s; }

        /* welcome banner */
        .dash-welcome {
            animation: fadeInLeft 0.6s 0.1s cubic-bezier(.4,0,.2,1) both;
        }

        /* content cards (lower sections) */
        .dash-card-anim {
            animation: fadeInUp 0.55s cubic-bezier(.4,0,.2,1) both;
        }
        .dash-card-anim.delay-1 { animation-delay: 0.15s; }
        .dash-card-anim.delay-2 { animation-delay: 0.28s; }
        .dash-card-anim.delay-3 { animation-delay: 0.42s; }

        /* alert flash messages */
        .alert {
            animation: fadeInRight 0.4s cubic-bezier(.4,0,.2,1) both;
        }

        /* stat card number counter glow on load */
        .stat-card { animation: pulseGlow 1.8s 0.6s ease-in-out; }

        /* sidebar nav links entrance */
        .sidebar-nav .nav-link {
            animation: fadeInLeft 0.35s cubic-bezier(.4,0,.2,1) both;
        }
        .sidebar-nav .nav-item:nth-child(1) .nav-link { animation-delay: 0.05s; }
        .sidebar-nav .nav-item:nth-child(2) .nav-link { animation-delay: 0.10s; }
        .sidebar-nav .nav-item:nth-child(3) .nav-link { animation-delay: 0.15s; }
        .sidebar-nav .nav-item:nth-child(4) .nav-link { animation-delay: 0.20s; }
        .sidebar-nav .nav-item:nth-child(5) .nav-link { animation-delay: 0.25s; }
        .sidebar-nav .nav-item:nth-child(6) .nav-link { animation-delay: 0.30s; }
        .sidebar-nav .nav-item:nth-child(7) .nav-link { animation-delay: 0.35s; }
        .sidebar-nav .nav-item:nth-child(8) .nav-link { animation-delay: 0.40s; }

        /* card hover - enhanced */
        .card { transition: transform 0.28s cubic-bezier(.4,0,.2,1), box-shadow 0.28s, border-color 0.28s !important; }
        .card:hover { transform: translateY(-3px) !important; }
        .stat-card:hover {
            transform: translateY(-4px) scale(1.01) !important;
            box-shadow: 0 12px 28px rgba(0,0,0,0.35) !important;
        }

        /* modal animation */
        .modal.fade .modal-dialog {
            transition: transform 0.32s cubic-bezier(.4,0,.2,1), opacity 0.32s !important;
            transform: scale(0.88) translateY(-20px) !important;
            opacity: 0;
        }
        .modal.show .modal-dialog {
            transform: scale(1) translateY(0) !important;
            opacity: 1;
        }
    </style>

    <!-- Sidebar Toggle Script -->
    <script>
        (function() {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            function openSidebar() {
                sidebar.classList.add('sidebar-open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.remove('sidebar-open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (toggle) toggle.addEventListener('click', function() {
                sidebar.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
            });

            if (overlay) overlay.addEventListener('click', closeSidebar);

            document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) closeSidebar();
                });
            });

            /* Alert auto-dismiss with slide animation */
            document.querySelectorAll('.alert-dismissible .btn-close').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const alert = this.closest('.alert');
                    alert.style.transition = 'opacity 0.3s, transform 0.3s';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(20px)';
                    setTimeout(function() { alert.remove(); }, 300);
                });
            });
        })();
    </script>

    <!-- Custom Scripts -->
    @stack('scripts')
</body>
</html>