<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $buku->judul }} - Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @vite(['resources/css/app.css'])

    <style>
        body {
            background: var(--bg-primary);
        }
        
        .navbar-custom {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            border-bottom: 1px solid var(--border-color);
        }
        
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: var(--text-primary) !important;
        }
        
        .navbar-custom .nav-link:hover {
            color: var(--accent-primary) !important;
        }

        .book-cover {
            background: linear-gradient(135deg, var(--accent-secondary) 0%, var(--accent-primary) 100%);
            border-radius: 15px;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .info-label {
            font-weight: 600;
            color: var(--accent-primary);
            width: 150px;
        }
        
        .breadcrumb {
            background: var(--bg-card);
            padding: 10px 15px;
            border-radius: 8px;
        }
        
        .breadcrumb-item a {
            color: var(--accent-primary);
            text-decoration: none;
        }
        
        .breadcrumb-item.active {
            color: var(--text-muted);
        }
    </style>
</head>

<body style="background: var(--bg-primary);">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('landing') }}">
                <i class="bi bi-book-fill" style="color: var(--accent-primary);"></i> Perpustakaan Digital
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.katalog') }}">Katalog</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm ms-2" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm ms-2" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('landing') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.katalog') }}">Katalog</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($buku->judul, 50) }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Book Cover & Actions -->
            <div class="col-md-4">
                <div class="sticky-top" style="top: 100px;">
                    <!-- Book Cover -->
                    <div class="book-cover mb-4">
                        <i class="bi bi-book text-white" style="font-size: 10rem; opacity: 0.8;"></i>
                    </div>

                    <!-- Actions -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Aksi</h6>

                            @auth
                                @if(auth()->user()->isUser())
                                    @if($buku->stok > 0)
                                        <a href="{{ route('peminjaman.create', ['buku_id' => $buku->id]) }}"
                                            class="btn btn-primary w-100 mb-2">
                                            <i class="bi bi-bookmark-plus"></i> Pinjam Buku Ini
                                        </a>
                                    @else
                                        <button class="btn btn-secondary w-100 mb-2" disabled>
                                            <i class="bi bi-x-circle"></i> Stok Habis
                                        </button>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('register') }}" class="btn btn-primary w-100 mb-2">
                                    <i class="bi bi-person-plus"></i> Daftar untuk Pinjam
                                </a>
                            @endauth

                            <a href="{{ route('public.katalog') }}" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                            </a>
                        </div>
                    </div>

                    <!-- Availability -->
                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Ketersediaan</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Status:</span>
                                <strong class="{{ $buku->stok > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $buku->stok > 0 ? 'Tersedia' : 'Habis' }}
                                </strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Stok:</span>
                                <strong>{{ $buku->stok }} buku</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Sedang Dipinjam:</span>
                                <strong>{{ $buku->sedangDipinjam() }} buku</strong>
                            </div>

                            @if($buku->stok > 0)
                                <div class="progress mt-3" style="height: 8px;">
                                    <div class="progress-bar bg-success"
                                        style="width: {{ ($buku->stok / ($buku->stok + $buku->sedangDipinjam())) * 100 }}%">
                                    </div>
                                </div>
                                <small class="text-muted">Tersedia untuk dipinjam</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book Details -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <!-- Title -->
                        <h2 class="fw-bold mb-3">{{ $buku->judul }}</h2>

                        @if($buku->kategori)
                            <span class="badge bg-primary mb-3">
                                <i class="bi bi-tag"></i> {{ $buku->kategori }}
                            </span>
                        @endif

                        <!-- Info Table -->
                        <table class="table table-borderless">
                            <tr>
                                <td class="info-label">Pengarang</td>
                                <td>: <strong>{{ $buku->pengarang }}</strong></td>
                            </tr>
                            <tr>
                                <td class="info-label">Penerbit</td>
                                <td>: {{ $buku->penerbit }}</td>
                            </tr>
                            <tr>
                                <td class="info-label">Tahun Terbit</td>
                                <td>: {{ $buku->tahun_terbit }}</td>
                            </tr>
                            @if($buku->isbn)
                                <tr>
                                    <td class="info-label">ISBN</td>
                                    <td>: <code>{{ $buku->isbn }}</code></td>
                                </tr>
                            @endif
                        </table>

                        <!-- Description -->
                        @if($buku->deskripsi)
                            <hr class="my-4">
                            <h5 class="fw-bold mb-3">Deskripsi</h5>
                            <p class="text-muted">{{ $buku->deskripsi }}</p>
                        @endif

                        <!-- CTA untuk Guest -->
                        @guest
                            <div class="alert alert-primary border-0 mt-4">
                                <h6 class="alert-heading fw-bold">
                                    <i class="bi bi-lock-fill"></i> Login untuk Meminjam
                                </h6>
                                <p class="mb-2">
                                    Daftar atau login untuk dapat meminjam buku ini dan koleksi lainnya.
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                                        Daftar Gratis
                                    </a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                                        Login
                                    </a>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>

                <!-- Riwayat Peminjaman (if any) -->
                @if($buku->transaksis->count() > 0)
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-white border-0">
                            <h6 class="mb-0 fw-bold">
                                <i class="bi bi-clock-history"></i> Riwayat Peminjaman Terbaru
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($buku->transaksis->take(5) as $transaksi)
                                            <tr>
                                                <td>{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                                <td>
                                                    <span class="badge
                                                                @if($transaksi->status == 'dipinjam') bg-warning
                                                                @elseif($transaksi->status == 'dikembalikan') bg-success
                                                                @else bg-danger
                                                                @endif">
                                                        {{ ucfirst($transaksi->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-4 bg-dark text-white mt-5">
        <div class="container text-center">
            <p class="mb-0 text-muted small">
                © {{ date('Y') }} Perpustakaan Sekolah Digital. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>