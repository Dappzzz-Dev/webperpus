<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Buku - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css'])
    <style>
        body { background: var(--bg-primary); }

        /* ─── SCROLL REVEAL ─── */
        [data-reveal] {
            opacity: 0;
            transition: opacity 0.55s cubic-bezier(.4,0,.2,1),
                        transform 0.55s cubic-bezier(.4,0,.2,1);
        }
        [data-reveal="up"]   { transform: translateY(32px); }
        [data-reveal="left"] { transform: translateX(-36px); }
        [data-reveal="zoom"] { transform: scale(0.9); }
        [data-reveal].revealed { opacity: 1; transform: none; }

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
        .navbar-custom.scrolled { box-shadow: 0 2px 24px rgba(0,0,0,0.6); }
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
        .navbar-custom .nav-link:hover { color: #fff !important; background: rgba(255,255,255,0.08); }
        .navbar-custom .nav-link.active-nav { color: var(--accent-primary) !important; background: rgba(20,184,166,0.1); }
        .navbar-custom .nav-divider { width: 1px; height: 20px; background: rgba(255,255,255,0.1); margin: 0 6px; }
        .navbar-custom .btn-login {
            color: rgba(203,213,225,0.9) !important; font-size: 0.875rem; font-weight: 500;
            padding: 7px 16px !important; border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.12) !important;
            background: rgba(255,255,255,0.05) !important;
            transition: all 0.2s ease; display: flex; align-items: center; gap: 6px;
        }
        .navbar-custom .btn-login:hover { background: rgba(255,255,255,0.1) !important; border-color: rgba(255,255,255,0.2) !important; color: #fff !important; }
        .navbar-custom .btn-register {
            font-size: 0.875rem; font-weight: 600;
            padding: 7px 18px; border-radius: 8px;
            background: linear-gradient(135deg, var(--accent-secondary), var(--accent-primary)) !important;
            border: none !important; color: #fff !important;
            transition: all 0.2s ease; display: flex; align-items: center; gap: 6px;
            box-shadow: 0 0 16px rgba(20,184,166,0.25);
        }
        .navbar-custom .btn-register:hover { transform: translateY(-1px); box-shadow: 0 4px 20px rgba(20,184,166,0.4); filter: brightness(1.1); }
        .navbar-toggler { border-color: var(--border-color); }
        .navbar-toggler-icon { filter: invert(1); }

        /* ─── SEARCH ─── */
        .search-box {
            border-radius: 12px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            transition: all 0.25s;
        }
        .search-box:focus {
            background: var(--bg-tertiary);
            border-color: var(--accent-primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px var(--accent-light);
        }

        /* ─── BOOK CARD ─── */
        .book-cover {
            background: linear-gradient(135deg, var(--accent-secondary) 0%, var(--accent-primary) 100%);
            border-radius: 8px; height: 180px;
            display: flex; align-items: center; justify-content: center;
            transition: transform 0.3s;
        }
        .book-card {
            transition: transform 0.35s cubic-bezier(.4,0,.2,1),
                        box-shadow 0.35s,
                        border-color 0.35s;
            background: var(--bg-card);
            border: 1px solid var(--border-color) !important;
            border-radius: 12px;
            overflow: hidden;
        }
        .book-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 14px 30px rgba(20,184,166,0.18) !important;
            border-color: rgba(20,184,166,0.5) !important;
        }
        .book-card:hover .book-cover { transform: scale(1.04); }

        /* ─── PAGE HEADER ENTRANCE ─── */
        .page-header-title {
            animation: slideDown 0.7s cubic-bezier(.4,0,.2,1) both;
        }
        .page-header-sub {
            animation: slideDown 0.7s 0.12s cubic-bezier(.4,0,.2,1) both;
        }
        .search-row {
            animation: slideDown 0.7s 0.24s cubic-bezier(.4,0,.2,1) both;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── MODAL ANIMATION (handled in JS) ─── */
    </style>
</head>
<body>

    <!-- ── NAVBAR ── -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top" id="mainNav">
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}"><i class="bi bi-house"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active-nav" href="{{ route('public.katalog') }}"><i class="bi bi-grid-3x3-gap"></i> Katalog</a></li>
                    <li><div class="nav-divider d-none d-lg-block"></div></li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link btn-login ms-1" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-register" href="{{ route('register') }}"><i class="bi bi-person-plus-fill"></i> Daftar Gratis</a>
                        </li>
                    @else
                        <li class="nav-item ms-2">
                            <a class="btn btn-register" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- ── MAIN CONTENT ── -->
    <div class="container py-5">

        <!-- Header -->
        <div class="text-center mb-5">
            <h1 class="fw-bold mb-2 page-header-title" style="color:var(--text-primary);">📚 Katalog Buku</h1>
            <p class="text-muted lead page-header-sub">Jelajahi koleksi lengkap perpustakaan kami</p>
        </div>

        @guest
            <div class="alert alert-info border-0 mb-4 search-row" data-reveal="up">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Ingin meminjam buku?</strong> Daftar sekarang dan langsung pinjam buku favorit Anda!
                    </div>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus"></i> Daftar Gratis
                    </a>
                </div>
            </div>
        @endguest

        <!-- Search & Filter -->
        <form method="GET" action="{{ route('public.katalog') }}">
            <div class="row g-3 mb-4 search-row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control search-box"
                        placeholder="🔍 Cari judul, pengarang, atau penerbit..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select search-box">
                        <option value="">📂 Semua Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 search-box">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        <!-- Result Info -->
        <div class="d-flex justify-content-between align-items-center mb-3" data-reveal="up">
            <p class="text-muted mb-0">
                Menampilkan <strong>{{ $bukus->count() }}</strong> dari <strong>{{ $bukus->total() }}</strong> buku
            </p>
            @if(request('search') || request('kategori'))
                <a href="{{ route('public.katalog') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Reset Filter
                </a>
            @endif
        </div>

        <!-- Books Grid -->
        @if($bukus->count() > 0)
            <div class="row g-4 mb-4" id="booksGrid">
                @foreach($bukus as $buku)
                    <div class="col-lg-3 col-md-4 col-sm-6" data-reveal="up" data-delay="{{ ($loop->index % 4) * 70 }}">
                        <div class="card book-card border-0">
                            <div class="card-body p-3">
                                <div class="book-cover mb-3">
                                    <i class="bi bi-book text-white" style="font-size:4rem;"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color:var(--text-primary);">{{ Str::limit($buku->judul, 50) }}</h6>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-person"></i> {{ Str::limit($buku->pengarang, 30) }}<br>
                                    <i class="bi bi-building"></i> {{ Str::limit($buku->penerbit, 30) }}<br>
                                    <i class="bi bi-calendar"></i> {{ $buku->tahun_terbit }}
                                </p>
                                @if($buku->kategori)
                                    <span class="badge mb-2" style="background:var(--bg-tertiary);color:var(--text-primary);border:1px solid var(--border-color);">
                                        <i class="bi bi-tag"></i> {{ $buku->kategori }}
                                    </span>
                                @endif
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                        <i class="bi bi-{{ $buku->stok > 0 ? 'check' : 'x' }}-circle"></i>
                                        {{ $buku->stok > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                    <a href="{{ route('public.buku.show', $buku->id) }}" class="btn btn-sm btn-outline-primary">
                                        Detail <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center" data-reveal="up">
                {{ $bukus->links() }}
            </div>
        @else
            <div class="card border-0" data-reveal="zoom">
                <div class="card-body text-center py-5">
                    <i class="bi bi-search" style="font-size:5rem;opacity:0.2;color:var(--text-muted);"></i>
                    <h4 class="mt-3 mb-2" style="color:var(--text-primary);">Tidak ada buku ditemukan</h4>
                    <p class="text-muted mb-3">Coba gunakan kata kunci lain atau reset filter</p>
                    <a href="{{ route('public.katalog') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise"></i> Reset Pencarian
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- ── FOOTER ── -->
    <footer class="py-4 text-white mt-5" style="background:var(--bg-secondary);border-top:1px solid var(--border-color);">
        <div class="container text-center" data-reveal="up">
            <p class="mb-0 text-muted small">
                <i class="bi bi-book-fill" style="color:var(--accent-primary);"></i>
                © {{ date('Y') }} Perpustakaan Sekolah Digital. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        /* ── 1. NAVBAR scroll shadow ── */
        const nav = document.getElementById('mainNav');
        if (nav) {
            window.addEventListener('scroll', () => {
                nav.classList.toggle('scrolled', window.scrollY > 20);
            }, { passive: true });
        }

        /* ── 2. INTERSECTION OBSERVER — scroll reveal ── */
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = parseInt(entry.target.dataset.delay || 0);
                    setTimeout(() => entry.target.classList.add('revealed'), delay);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

        document.querySelectorAll('[data-reveal]').forEach(el => observer.observe(el));

        /* ── 3. STAGGERED ENTRY on page load (first visible cards) ── */
        document.querySelectorAll('#booksGrid [data-reveal]').forEach((el, i) => {
            if (i < 8) {
                // cards already in viewport on load — force trigger after short delay
                setTimeout(() => {
                    if (!el.classList.contains('revealed')) {
                        el.classList.add('revealed');
                    }
                }, 100 + i * 60);
            }
        });

        /* ── 4. BOOTSTRAP MODAL animations ── */
        document.addEventListener('show.bs.modal', function (e) {
            const dialog = e.target.querySelector('.modal-dialog');
            if (!dialog) return;
            dialog.style.cssText = 'transform:scale(0.88) translateY(-24px);opacity:0;transition:transform 0.32s cubic-bezier(.4,0,.2,1),opacity 0.32s cubic-bezier(.4,0,.2,1);';
            requestAnimationFrame(() => requestAnimationFrame(() => {
                dialog.style.transform = 'scale(1) translateY(0)';
                dialog.style.opacity = '1';
            }));
        });

        document.addEventListener('hide.bs.modal', function (e) {
            const dialog = e.target.querySelector('.modal-dialog');
            if (!dialog) return;
            dialog.style.transform = 'scale(0.92) translateY(12px)';
            dialog.style.opacity = '0';
        });

        /* ── 5. SEARCH INPUT focus animation ── */
        document.querySelectorAll('.search-box').forEach(el => {
            el.addEventListener('focus', function () {
                this.parentElement.style.transform = 'scale(1.01)';
                this.parentElement.style.transition = 'transform 0.2s';
            });
            el.addEventListener('blur', function () {
                this.parentElement.style.transform = '';
            });
        });

        /* ── 6. ALERT TOAST dismiss — slide out ── */
        document.querySelectorAll('.alert-dismissible .btn-close').forEach(btn => {
            btn.addEventListener('click', function () {
                const alert = this.closest('.alert');
                alert.style.transition = 'opacity 0.3s, transform 0.3s';
                alert.style.opacity = '0';
                alert.style.transform = 'translateX(20px)';
                setTimeout(() => alert.remove(), 300);
            });
        });
    })();
    </script>
</body>
</html>
