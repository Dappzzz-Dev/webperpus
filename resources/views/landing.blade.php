<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Sekolah Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css'])
    <style>
        /* ─── SCROLL ANIMATION BASE ─── */
        [data-reveal] {
            opacity: 0;
            transition: opacity 0.65s cubic-bezier(.4,0,.2,1),
                        transform 0.65s cubic-bezier(.4,0,.2,1);
        }
        [data-reveal="up"]    { transform: translateY(40px); }
        [data-reveal="down"]  { transform: translateY(-40px); }
        [data-reveal="left"]  { transform: translateX(-50px); }
        [data-reveal="right"] { transform: translateX(50px); }
        [data-reveal="zoom"]  { transform: scale(0.88); }
        [data-reveal="flip"]  { transform: perspective(600px) rotateY(25deg) translateY(20px); }
        [data-reveal].revealed {
            opacity: 1;
            transform: none;
        }

        /* ─── HERO SECTION ─── */
        .hero-section {
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
            color: white;
            padding: 120px 0 100px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(circle at 20% 50%, rgba(20,184,166,0.12) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(13,148,136,0.1) 0%, transparent 50%);
        }
        .hero-section > * { position: relative; z-index: 1; }

        /* floating particles */
        .particle {
            position: absolute;
            border-radius: 50%;
            background: var(--accent-primary);
            opacity: 0.06;
            animation: floatUp linear infinite;
        }
        @keyframes floatUp {
            0%   { transform: translateY(0) scale(1); opacity: 0; }
            10%  { opacity: 0.06; }
            90%  { opacity: 0.06; }
            100% { transform: translateY(-120vh) scale(0.6); opacity: 0; }
        }

        /* hero text entrance */
        .hero-title {
            animation: heroSlideIn 0.9s cubic-bezier(.4,0,.2,1) both;
        }
        .hero-sub {
            animation: heroSlideIn 0.9s 0.15s cubic-bezier(.4,0,.2,1) both;
        }
        .hero-cta {
            animation: heroSlideIn 0.9s 0.3s cubic-bezier(.4,0,.2,1) both;
        }
        .hero-badges {
            animation: heroSlideIn 0.9s 0.45s cubic-bezier(.4,0,.2,1) both;
        }
        .hero-icon-col {
            animation: heroIconIn 1.1s 0.3s cubic-bezier(.4,0,.2,1) both;
        }
        @keyframes heroSlideIn {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes heroIconIn {
            from { opacity: 0; transform: scale(0.7) rotate(-10deg); }
            to   { opacity: 1; transform: scale(1) rotate(0deg); }
        }
        .hero-book-pulse {
            animation: bookPulse 4s ease-in-out infinite;
        }
        @keyframes bookPulse {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.2; }
            50%       { transform: translateY(-18px) rotate(3deg); opacity: 0.28; }
        }

        /* ─── NAVBAR ─── */
        .navbar-custom {
            background: rgba(15,23,42,0.97);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 1px 0 rgba(255,255,255,0.06), 0 4px 20px rgba(0,0,0,0.4);
            border-bottom: 1px solid rgba(255,255,255,0.07);
            padding: 0; height: 64px;
            transition: box-shadow 0.3s;
        }
        .navbar-custom.scrolled {
            box-shadow: 0 2px 24px rgba(0,0,0,0.6);
        }
        .navbar-custom .container { height: 100%; }
        .navbar-custom .navbar-brand {
            color: var(--text-primary) !important;
            font-size: 1.05rem; letter-spacing: -0.3px;
            display: flex; align-items: center; gap: 9px; padding: 0;
        }
        .navbar-custom .navbar-brand .brand-icon {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--accent-secondary), var(--accent-primary));
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
            transition: transform 0.3s;
        }
        .navbar-custom .navbar-brand:hover .brand-icon { transform: rotate(-8deg) scale(1.08); }
        .navbar-custom .navbar-nav { align-items: center; gap: 2px; }
        .navbar-custom .nav-link {
            color: rgba(203,213,225,0.85) !important;
            font-size: 0.875rem; font-weight: 500;
            padding: 6px 14px !important; border-radius: 8px;
            transition: all 0.2s ease;
        }
        .navbar-custom .nav-link:hover {
            color: #fff !important; background: rgba(255,255,255,0.08);
        }
        .navbar-custom .nav-link.active-nav {
            color: var(--accent-primary) !important;
            background: rgba(20,184,166,0.1);
        }
        .navbar-custom .nav-divider {
            width: 1px; height: 20px;
            background: rgba(255,255,255,0.1); margin: 0 6px;
        }
        .navbar-custom .btn-login {
            color: rgba(203,213,225,0.9) !important;
            font-size: 0.875rem; font-weight: 500;
            padding: 7px 16px !important; border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.12) !important;
            background: rgba(255,255,255,0.05) !important;
            transition: all 0.2s ease;
            display: flex; align-items: center; gap: 6px;
        }
        .navbar-custom .btn-login:hover {
            background: rgba(255,255,255,0.1) !important;
            border-color: rgba(255,255,255,0.2) !important;
            color: #fff !important;
        }
        .navbar-custom .btn-register {
            font-size: 0.875rem; font-weight: 600;
            padding: 7px 18px; border-radius: 8px;
            background: linear-gradient(135deg, var(--accent-secondary), var(--accent-primary)) !important;
            border: none !important; color: #fff !important;
            transition: all 0.2s ease;
            display: flex; align-items: center; gap: 6px;
            box-shadow: 0 0 16px rgba(20,184,166,0.25);
        }
        .navbar-custom .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(20,184,166,0.4);
            filter: brightness(1.1);
        }

        /* ─── CARDS ─── */
        .feature-card {
            transition: transform 0.35s cubic-bezier(.4,0,.2,1),
                        box-shadow 0.35s cubic-bezier(.4,0,.2,1),
                        border-color 0.35s;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            box-shadow: var(--shadow-md);
            border-radius: 12px; height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 16px 32px rgba(20,184,166,0.2);
            border-color: var(--accent-primary);
        }
        .feature-icon {
            width: 60px; height: 60px;
            background: var(--accent-light); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
            transition: transform 0.3s, background 0.3s;
        }
        .feature-card:hover .feature-icon {
            transform: scale(1.12) rotate(-4deg);
            background: rgba(20,184,166,0.18);
        }
        .feature-icon i { font-size: 1.8rem; color: var(--accent-primary); }

        .stat-card {
            background: var(--bg-card); border: 1px solid var(--border-color);
            border-radius: 12px; padding: 30px; text-align: center;
            box-shadow: var(--shadow-md);
            transition: transform 0.35s cubic-bezier(.4,0,.2,1), border-color 0.35s;
        }
        .stat-card:hover { transform: translateY(-6px); border-color: var(--accent-primary); }
        .stat-number {
            font-size: 2.5rem; font-weight: 700; color: var(--accent-primary);
        }

        .book-card {
            transition: transform 0.35s cubic-bezier(.4,0,.2,1),
                        box-shadow 0.35s;
            background: var(--bg-card);
            border: 1px solid var(--border-color) !important;
            border-radius: 12px;
        }
        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(20,184,166,0.18) !important;
            border-color: var(--accent-primary) !important;
        }

        /* counter animation */
        .stat-number[data-count] { transition: color 0.3s; }
    </style>
</head>
<body>

    <!-- ── NAVBAR ── -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('landing') }}">
                <span class="brand-icon"><i class="bi bi-book-fill text-white"></i></span>
                <span>Perpustakaan <span style="color:var(--accent-primary)">Digital</span></span>
            </a>
            <button class="navbar-toggler border-0 p-2" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav"
                style="background:rgba(255,255,255,0.07);border-radius:8px;">
                <i class="bi bi-list text-white" style="font-size:1.3rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.katalog') }}">Katalog</a></li>
                    <li><div class="nav-divider d-none d-lg-block"></div></li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link btn-login ms-1" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Masuk
                            </a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-register" href="{{ route('register') }}">
                                <i class="bi bi-person-plus-fill"></i> Daftar Gratis
                            </a>
                        </li>
                    @else
                        <li class="nav-item ms-2">
                            <a class="btn btn-register" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── FLOATING PARTICLES ── -->
    <div id="particles" aria-hidden="true"></div>

    <!-- ── HERO ── -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold mb-4 hero-title">Baca, Pinjam, Berkembang</h1>
                    <p class="lead mb-4 hero-sub">
                        Platform perpustakaan digital yang memudahkan Anda meminjam buku favorit
                        kapan saja, di mana saja. Proses cepat, mudah, dan 100% gratis!
                    </p>
                    <div class="d-flex gap-3 flex-wrap hero-cta">
                        <a href="{{ route('register') }}" class="btn btn-gradient btn-lg px-5">
                            <i class="bi bi-person-plus"></i> Mulai Sekarang
                        </a>
                        <a href="{{ route('public.katalog') }}" class="btn btn-outline-light btn-lg px-5">
                            <i class="bi bi-search"></i> Lihat Katalog
                        </a>
                    </div>
                    <div class="mt-4 hero-badges">
                        <small class="opacity-75">
                            <i class="bi bi-check-circle-fill" style="color:var(--accent-primary)"></i> Gratis selamanya &nbsp;
                            <i class="bi bi-check-circle-fill" style="color:var(--accent-primary)"></i> Tanpa kartu kredit &nbsp;
                            <i class="bi bi-check-circle-fill" style="color:var(--accent-primary)"></i> Proses instan
                        </small>
                    </div>
                </div>
                <div class="col-lg-6 text-center hero-icon-col">
                    <i class="bi bi-book hero-book-pulse" style="font-size:20rem; color:rgba(20,184,166,0.18);"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ── STATS ── -->
    <section class="py-5" id="tentang" style="background:var(--bg-secondary);">
        <div class="container">
            <div class="text-center mb-5" data-reveal="up">
                <h2 class="fw-bold" style="color:var(--text-primary);">Perpustakaan dalam Angka</h2>
                <p class="text-muted">Berkembang bersama ribuan pembaca lainnya</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-reveal="zoom" data-delay="0">
                    <div class="stat-card">
                        <i class="bi bi-book-fill" style="font-size:3.5rem;color:var(--accent-primary);"></i>
                        <h2 class="mt-3 mb-2 fw-bold stat-number" data-count="{{ $stats['totalBuku'] }}">0</h2>
                        <p class="text-muted mb-0">Total Koleksi Buku</p>
                        <small style="color:var(--accent-primary);">Dan terus bertambah!</small>
                    </div>
                </div>
                <div class="col-md-4" data-reveal="zoom" data-delay="120">
                    <div class="stat-card">
                        <i class="bi bi-check-circle-fill" style="font-size:3.5rem;color:var(--success);"></i>
                        <h2 class="mt-3 mb-2 fw-bold stat-number" data-count="{{ $stats['bukuTersedia'] }}">0</h2>
                        <p class="text-muted mb-0">Buku Tersedia</p>
                        <small style="color:var(--success);">Siap dipinjam hari ini</small>
                    </div>
                </div>
                <div class="col-md-4" data-reveal="zoom" data-delay="240">
                    <div class="stat-card">
                        <i class="bi bi-grid-fill" style="font-size:3.5rem;color:var(--warning);"></i>
                        <h2 class="mt-3 mb-2 fw-bold stat-number" data-count="{{ $stats['kategori'] }}">0</h2>
                        <p class="text-muted mb-0">Kategori Beragam</p>
                        <small style="color:var(--warning);">Fiksi, Pelajaran, Self-Help, dll</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── FEATURES ── -->
    <section class="py-5" id="fitur">
        <div class="container">
            <div class="text-center mb-5" data-reveal="up">
                <h2 class="fw-bold" style="color:var(--text-primary);">Kenapa Memilih Kami?</h2>
                <p class="text-muted">Kemudahan dalam genggaman Anda</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-reveal="up" data-delay="0">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto"><i class="bi bi-lightning-fill"></i></div>
                            <h5 class="fw-bold mb-3" style="color:var(--text-primary);">Proses Super Cepat</h5>
                            <p class="text-muted">Daftar dalam 2 menit, langsung bisa pinjam buku. Tidak perlu menunggu approval atau verifikasi!</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-reveal="up" data-delay="120">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto"><i class="bi bi-phone-fill"></i></div>
                            <h5 class="fw-bold mb-3" style="color:var(--text-primary);">Akses 24/7</h5>
                            <p class="text-muted">Cek katalog, pinjam, dan kembalikan buku dari mana saja, kapan saja. Fleksibel sesuai kebutuhan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-reveal="up" data-delay="240">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mx-auto"><i class="bi bi-shield-check"></i></div>
                            <h5 class="fw-bold mb-3" style="color:var(--text-primary);">100% Gratis</h5>
                            <p class="text-muted">Tidak ada biaya pendaftaran atau bulanan. Bayar hanya jika terlambat mengembalikan (Rp 1.000/hari).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── POPULAR BOOKS ── -->
    <section class="py-5" style="background:var(--bg-secondary);">
        <div class="container">
            <div class="text-center mb-5" data-reveal="up">
                <h2 class="fw-bold" style="color:var(--text-primary);">Buku Populer</h2>
                <p class="text-muted">Yang paling banyak dipinjam minggu ini</p>
            </div>
            <div class="row g-4">
                @forelse($bukuPopuler as $buku)
                    <div class="col-md-3" data-reveal="flip" data-delay="{{ $loop->index * 80 }}">
                        <div class="card book-card border-0">
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="p-4 rounded" style="background:linear-gradient(135deg,var(--accent-secondary) 0%,var(--accent-primary) 100%);">
                                        <i class="bi bi-book text-white" style="font-size:3.5rem;"></i>
                                    </div>
                                </div>
                                <h6 class="card-title fw-bold mb-2" style="color:var(--text-primary);">{{ Str::limit($buku->judul, 40) }}</h6>
                                <p class="card-text text-muted small mb-2">
                                    <i class="bi bi-person"></i> {{ $buku->pengarang }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-primary">
                                        <i class="bi bi-fire"></i> {{ $buku->transaksis_count }} peminjaman
                                    </span>
                                    <a href="{{ route('public.buku.show', $buku->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center" data-reveal="up">
                        <p class="text-muted">Belum ada data buku populer</p>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-5" data-reveal="up" data-delay="100">
                <a href="{{ route('public.katalog') }}" class="btn btn-gradient btn-lg px-5">
                    Lihat Semua Koleksi <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ── LATEST BOOKS ── -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-reveal="up">
                <h2 class="fw-bold" style="color:var(--text-primary);">Koleksi Terbaru</h2>
                <p class="text-muted">Buku-buku terbaru di perpustakaan kami</p>
            </div>
            <div class="row g-4">
                @foreach($bukuTerbaru as $buku)
                    <div class="col-md-4" data-reveal="up" data-delay="{{ $loop->index * 80 }}">
                        <div class="card book-card border-0 shadow-sm">
                            <div class="card-body">
                                <span class="badge bg-success mb-2"><i class="bi bi-stars"></i> Baru!</span>
                                <h6 class="card-title fw-bold" style="color:var(--text-primary);">{{ Str::limit($buku->judul, 50) }}</h6>
                                <p class="card-text text-muted small">
                                    <i class="bi bi-person"></i> {{ $buku->pengarang }}<br>
                                    <i class="bi bi-building"></i> {{ $buku->penerbit }}<br>
                                    <i class="bi bi-calendar"></i> {{ $buku->tahun_terbit }}
                                </p>
                                @if($buku->kategori)
                                    <span class="badge bg-info mb-2">{{ $buku->kategori }}</span>
                                @endif
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">Stok: {{ $buku->stok }}</span>
                                    <a href="{{ route('public.buku.show', $buku->id) }}" class="btn btn-sm btn-primary">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ── CTA ── -->
    <section class="py-5" style="background:linear-gradient(135deg,var(--accent-secondary) 0%,var(--accent-primary) 100%);">
        <div class="container text-center text-white" data-reveal="zoom">
            <h2 class="fw-bold mb-4">Siap Memulai Perjalanan Membaca Anda?</h2>
            <p class="lead mb-4">Bergabunglah dengan ribuan pembaca lainnya dan akses koleksi buku terbaik kami</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5">
                <i class="bi bi-person-plus"></i> Daftar Gratis Sekarang
            </a>
            <p class="mt-3 mb-0 opacity-75">
                <small>Proses registrasi hanya 2 menit • Langsung aktif • Tidak perlu kartu kredit</small>
            </p>
        </div>
    </section>

    <!-- ── FOOTER ── -->
    <footer class="py-5 text-white" style="background:var(--bg-secondary);border-top:1px solid var(--border-color);">
        <div class="container">
            <div class="row" data-reveal="up">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-book-fill" style="color:var(--accent-primary);"></i> Perpustakaan Sekolah Digital
                    </h5>
                    <p class="text-muted">Platform perpustakaan digital yang memudahkan akses ke ribuan buku berkualitas untuk mendukung pembelajaran Anda.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('landing') }}" class="text-muted text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="{{ route('public.katalog') }}" class="text-muted text-decoration-none">Katalog</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-muted text-decoration-none">Login</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}" class="text-muted text-decoration-none">Register</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><i class="bi bi-envelope"></i> perpus@sekolah.sch.id</li>
                        <li class="mb-2"><i class="bi bi-phone"></i> (021) 1234-5678</li>
                        <li class="mb-2"><i class="bi bi-geo-alt"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color:var(--border-color);opacity:0.3;">
            <div class="text-center text-muted">
                <p class="mb-0">© {{ date('Y') }} Perpustakaan Sekolah Digital. Made with <i class="bi bi-heart-fill" style="color:var(--accent-primary);"></i> for education.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        /* ── 1. NAVBAR shadow on scroll ── */
        const nav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('scrolled', window.scrollY > 40);
        }, { passive: true });

        /* ── 2. FLOATING PARTICLES ── */
        const container = document.getElementById('particles');
        for (let i = 0; i < 18; i++) {
            const p = document.createElement('span');
            p.className = 'particle';
            const size = Math.random() * 60 + 20;
            p.style.cssText = `
                width:${size}px; height:${size}px;
                left:${Math.random() * 100}%;
                bottom:-${size}px;
                animation-duration:${Math.random() * 18 + 12}s;
                animation-delay:${Math.random() * 10}s;
                position:fixed; pointer-events:none; z-index:0;
            `;
            container.appendChild(p);
        }

        /* ── 3. INTERSECTION OBSERVER — scroll reveal ── */
        const revealItems = document.querySelectorAll('[data-reveal]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = parseInt(entry.target.dataset.delay || 0);
                    setTimeout(() => {
                        entry.target.classList.add('revealed');
                        // counter animation for stat numbers
                        entry.target.querySelectorAll('[data-count]').forEach(el => animateCount(el));
                        if (entry.target.hasAttribute('data-count')) animateCount(entry.target);
                    }, delay);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

        revealItems.forEach(el => observer.observe(el));

        /* ── 4. COUNTER ANIMATION ── */
        function animateCount(el) {
            const target = parseInt(el.dataset.count);
            if (!target) return;
            const duration = 1400;
            const step = 16;
            const steps = duration / step;
            let current = 0;
            const increment = target / steps;
            const timer = setInterval(() => {
                current = Math.min(current + increment, target);
                el.textContent = Math.floor(current) + '+';
                if (current >= target) clearInterval(timer);
            }, step);
        }

        /* ── 5. BOOTSTRAP MODAL — smooth animation override ── */
        document.addEventListener('show.bs.modal', function (e) {
            const modal = e.target;
            const dialog = modal.querySelector('.modal-dialog');
            if (!dialog) return;
            dialog.style.transform = 'scale(0.88) translateY(-20px)';
            dialog.style.opacity = '0';
            dialog.style.transition = 'transform 0.32s cubic-bezier(.4,0,.2,1), opacity 0.32s cubic-bezier(.4,0,.2,1)';
            requestAnimationFrame(() => requestAnimationFrame(() => {
                dialog.style.transform = 'scale(1) translateY(0)';
                dialog.style.opacity = '1';
            }));
        });

        document.addEventListener('hide.bs.modal', function (e) {
            const dialog = e.target.querySelector('.modal-dialog');
            if (!dialog) return;
            dialog.style.transform = 'scale(0.92) translateY(10px)';
            dialog.style.opacity = '0';
        });

        /* ── 6. SMOOTH SCROLL for anchor links ── */
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    })();
    </script>
</body>
</html>
