<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h3 fw-bold mb-1" style="color:var(--text-primary);">Dashboard Siswa</h2>
                <p class="text-muted mb-0">Hai {{ auth()->user()->name }}, selamat datang kembali!</p>
            </div>
        </div>
    </x-slot>

    {{-- ── WELCOME BANNER ── --}}
    <div class="card mb-4 border-0 shadow-sm dash-welcome"
        style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);overflow:hidden;position:relative;">
        {{-- decorative circle --}}
        <div style="position:absolute;right:-40px;top:-40px;width:200px;height:200px;border-radius:50%;
                    background:rgba(255,255,255,0.07);pointer-events:none;"></div>
        <div style="position:absolute;right:60px;bottom:-60px;width:150px;height:150px;border-radius:50%;
                    background:rgba(255,255,255,0.05);pointer-events:none;"></div>
        <div class="card-body text-white p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-2 text-white">
                        <i class="bi bi-emoji-smile"></i> Selamat Datang di Perpustakaan Digital!
                    </h3>
                    <p class="mb-3 opacity-90">
                        Jelajahi ribuan koleksi buku, pinjam favorit Anda, dan tingkatkan wawasan.<br>
                        Anda dapat meminjam hingga <strong>3 buku</strong> secara bersamaan.
                    </p>
                    <a href="{{ route('katalog.index') }}" class="btn btn-light me-2">
                        <i class="bi bi-search"></i> Jelajahi Katalog
                    </a>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-outline-light">
                        <i class="bi bi-plus-circle"></i> Pinjam Buku
                    </a>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <i class="bi bi-book-half" style="font-size:8rem;opacity:0.2;animation:bookFloat 3.5s ease-in-out infinite;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ── STAT CARDS ── --}}
    <div class="row g-4 mb-4 dash-stat-row">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1" style="font-size:0.85rem;">Buku Tersedia</p>
                            <h2 class="fw-bold mb-0 text-success">{{ $bukuTersedia }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded p-2">
                            <i class="bi bi-check-circle-fill text-success" style="font-size:1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-muted">Siap untuk dipinjam</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1" style="font-size:0.85rem;">Total Koleksi</p>
                            <h2 class="fw-bold mb-0 text-primary">{{ $totalBuku }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded p-2">
                            <i class="bi bi-journals text-primary" style="font-size:1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-muted">Buku di perpustakaan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1" style="font-size:0.85rem;">Sedang Dipinjam</p>
                            <h2 class="fw-bold mb-0 text-warning">{{ $activePeminjaman }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded p-2">
                            <i class="bi bi-book-half text-warning" style="font-size:1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-muted">Dari maksimal 3 buku</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1" style="font-size:0.85rem;">Slot Tersisa</p>
                            <h2 class="fw-bold mb-0 text-info">{{ 3 - $activePeminjaman }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded p-2">
                            <i class="bi bi-bookmark-check text-info" style="font-size:1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-muted">Buku bisa dipinjam lagi</small>
                </div>
            </div>
        </div>
    </div>

    {{-- ── WARNING jika pinjaman terlambat ── --}}
    @if($myTransaksis->where('status','dipinjam')->filter(function($t){ return now()->gt($t->batas_kembali); })->count() > 0)
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Perhatian!</strong> Anda memiliki buku yang melewati batas pengembalian.
            <a href="{{ route('peminjaman.index') }}" class="alert-link">Cek sekarang →</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── BUKU TERBARU + RIWAYAT ── --}}
    <div class="row g-4">
        <div class="col-lg-8 dash-card-anim delay-1">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-star-fill text-warning"></i> Buku Terbaru
                        </h5>
                        <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @forelse($bukuTerbaru as $buku)
                            <div class="col-md-6">
                                <div class="card h-100 border" style="transition:transform 0.25s,box-shadow 0.25s;"
                                    onmouseenter="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 20px rgba(20,184,166,0.15)'"
                                    onmouseleave="this.style.transform='';this.style.boxShadow=''">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="rounded p-2" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);">
                                                    <i class="bi bi-book text-white" style="font-size:1.4rem;"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="card-title fw-bold mb-1">{{ Str::limit($buku->judul,38) }}</h6>
                                                <p class="card-text text-muted small mb-2">
                                                    <i class="bi bi-person"></i> {{ $buku->pengarang }}<br>
                                                    <i class="bi bi-calendar"></i> {{ $buku->tahun_terbit }}
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                                        Stok: {{ $buku->stok }}
                                                    </span>
                                                    <a href="{{ route('katalog.show', $buku) }}" class="btn btn-sm btn-outline-primary">
                                                        Detail
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4 text-muted">
                                <i class="bi bi-inbox" style="font-size:3rem;opacity:0.3;"></i>
                                <p class="mt-2 mb-0">Belum ada buku tersedia</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 dash-card-anim delay-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-clock-history text-info"></i> Riwayat Saya
                        </h5>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                </div>
                <div class="card-body">
                    @forelse($myTransaksis as $transaksi)
                        <div class="mb-3 pb-3 {{ $loop->last ? '' : 'border-bottom' }}"
                            style="animation:fadeInUp 0.4s {{ $loop->index * 0.07 }}s both;">
                            <h6 class="fw-bold mb-1">{{ Str::limit($transaksi->buku->judul,30) }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-calendar"></i> {{ $transaksi->tanggal_pinjam->format('d M Y') }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge @if($transaksi->status=='dipinjam') bg-warning @elseif($transaksi->status=='dikembalikan') bg-success @else bg-danger @endif">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                                @if($transaksi->status == 'dipinjam')
                                    <small class="text-muted">
                                        Kembali: {{ $transaksi->batas_kembali->format('d M') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size:3rem;opacity:0.3;"></i>
                            <p class="mt-2 mb-0">Belum ada riwayat</p>
                            <a href="{{ route('peminjaman.create') }}" class="btn btn-sm btn-primary mt-2">
                                Pinjam Sekarang
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── TIPS & PERATURAN ── --}}
    <div class="row g-4 mt-1">
        <div class="col-md-6 dash-card-anim delay-2">
            <div class="card border-0 shadow-sm" style="border-left:4px solid #667eea !important;">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-primary"></i> Cara Meminjam Buku
                    </h5>
                    <ol class="mb-0" style="color:var(--text-secondary);">
                        <li class="mb-2">Cari buku di katalog atau klik "Pinjam Buku"</li>
                        <li class="mb-2">Pilih buku dan tentukan durasi (1–14 hari)</li>
                        <li class="mb-2">Klik "Pinjam" — Langsung aktif tanpa approval!</li>
                        <li class="mb-2">Kembalikan sebelum batas waktu untuk hindari denda</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-6 dash-card-anim delay-3">
            <div class="card border-0 shadow-sm" style="border-left:4px solid #f5576c !important;">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-exclamation-triangle text-danger"></i> Peraturan Penting
                    </h5>
                    <ul class="mb-0" style="color:var(--text-secondary);">
                        <li class="mb-2">Maksimal <strong>3 buku</strong> dapat dipinjam bersamaan</li>
                        <li class="mb-2">Durasi peminjaman: <strong>1–14 hari</strong></li>
                        <li class="mb-2">Denda keterlambatan: <strong>Rp 1.000/hari</strong></li>
                        <li class="mb-2">Jaga kebersihan dan kondisi buku</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
<style>
    @keyframes bookFloat {
        0%,100% { transform: translateY(0) rotate(0deg); }
        50%      { transform: translateY(-14px) rotate(2deg); }
    }
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(18px); }
        to   { opacity:1; transform:translateY(0); }
    }
</style>
<script>
(function() {
    /* Counter animation untuk stat cards */
    document.querySelectorAll('.dash-stat-row h2').forEach(function(el) {
        const num = parseInt(el.textContent.trim());
        if (isNaN(num) || num < 2) return;
        const cls = el.className;
        let curr = 0;
        const step = Math.max(1, Math.ceil(num / 28));
        el.textContent = '0';
        const t = setInterval(function() {
            curr = Math.min(curr + step, num);
            el.textContent = curr;
            el.className = cls; /* preserve color classes */
            if (curr >= num) clearInterval(t);
        }, 32);
    });
})();
</script>
@endpush
