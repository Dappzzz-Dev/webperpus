<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h3 fw-bold mb-1" style="color:var(--text-primary);">Dashboard Admin</h2>
                <p class="text-muted mb-0">Selamat datang kembali, {{ auth()->user()->name }}!</p>
            </div>
            <div class="text-end">
                <small class="text-muted">
                    <i class="bi bi-calendar"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}
                </small>
            </div>
        </div>
    </x-slot>

    {{-- ── STAT CARDS (gradient) — staggered scale-in ── --}}
    <div class="row g-3 mb-4 dash-stat-row">
        <div class="col-md-3">
            <div class="card border-0 h-100 stat-card">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="text-white-50 mb-1">Total Buku</p>
                            <h2 class="fw-bold mb-0">{{ $totalBuku }}</h2>
                            <small class="text-white-50"><i class="bi bi-arrow-up"></i> Koleksi lengkap</small>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded">
                            <i class="bi bi-book-fill text-white" style="font-size:2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="text-white-50 mb-1">Total Anggota</p>
                            <h2 class="fw-bold mb-0">{{ $totalAnggota }}</h2>
                            <small class="text-white-50"><i class="bi bi-people"></i> Siswa terdaftar</small>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded">
                            <i class="bi bi-people-fill text-white" style="font-size:2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="text-white-50 mb-1">Sedang Dipinjam</p>
                            <h2 class="fw-bold mb-0">{{ $totalPeminjaman }}</h2>
                            <small class="text-white-50"><i class="bi bi-arrow-repeat"></i> Transaksi aktif</small>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded">
                            <i class="bi bi-bookmark-check-fill text-white" style="font-size:2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#fa709a 0%,#fee140 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <p class="text-white-50 mb-1">Terlambat</p>
                            <h2 class="fw-bold mb-0">{{ $terlambat }}</h2>
                            <small class="text-white-50"><i class="bi bi-exclamation-triangle"></i> Perlu tindakan</small>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded">
                            <i class="bi bi-exclamation-triangle-fill text-white" style="font-size:2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECONDARY STATS — staggered fade-up ── --}}
    <div class="row g-3 mb-4 dash-sec-row">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Dikembalikan</small>
                            <h4 class="fw-bold mb-0">{{ $totalDikembalikan }}</h4>
                        </div>
                        <i class="bi bi-check-circle text-success" style="font-size:2rem;opacity:0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Buku Tersedia</small>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Buku::where('stok','>',0)->count() }}</h4>
                        </div>
                        <i class="bi bi-bookmark-star text-warning" style="font-size:2rem;opacity:0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Transaksi</small>
                            <h4 class="fw-bold mb-0">{{ \App\Models\Transaksi::count() }}</h4>
                        </div>
                        <i class="bi bi-graph-up text-info" style="font-size:2rem;opacity:0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Denda</small>
                            <h4 class="fw-bold mb-0 text-danger">Rp {{ number_format($totalDenda) }}</h4>
                            @if($terlambat > 0)
                                <small class="text-warning d-block">
                                    <i class="bi bi-exclamation-triangle"></i> {{ $terlambat }} belum dikembalikan
                                </small>
                            @endif
                        </div>
                        <i class="bi bi-cash-coin text-danger" style="font-size:2rem;opacity:0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── ALERT TERLAMBAT ── --}}
    @if($terlambat > 0)
        <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size:1.5rem;"></i>
                <div>
                    <strong>Perhatian!</strong> Ada {{ $terlambat }} peminjaman yang terlambat dikembalikan.
                    <a href="{{ route('transaksi.index') }}?status=dipinjam" class="alert-link">Lihat sekarang →</a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ── TABEL BUKU POPULER + PEMINJAMAN TERBARU ── --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6 dash-card-anim delay-1">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-star-fill text-warning"></i> Buku Terpopuler
                        </h5>
                        <a href="{{ route('buku.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                </div>
                <div class="card-body">
                    @forelse($bukuTerpopuler as $buku)
                        <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="me-3 d-flex align-items-center justify-content-center rounded-circle fw-bold"
                                style="width:38px;height:38px;background:var(--accent-light);color:var(--accent-primary);font-size:0.9rem;flex-shrink:0;">
                                {{ $loop->iteration }}
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold">{{ Str::limit($buku->judul, 38) }}</h6>
                                <small class="text-muted"><i class="bi bi-person"></i> {{ $buku->pengarang }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary"><i class="bi bi-fire"></i> {{ $buku->transaksis_count }} pinjam</span>
                                <br><small class="text-muted">Stok: {{ $buku->stok }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size:3rem;opacity:0.3;"></i>
                            <p class="mt-2 mb-0">Belum ada data peminjaman</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6 dash-card-anim delay-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-clock-history text-info"></i> Peminjaman Terbaru
                        </h5>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                </div>
                <div class="card-body">
                    @forelse($peminjamanTerbaru as $transaksi)
                        <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="me-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:46px;height:46px;background:var(--bg-tertiary);">
                                    <i class="bi bi-book" style="color:var(--accent-primary);font-size:1.3rem;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ Str::limit($transaksi->buku->judul, 38) }}</h6>
                                <small class="text-muted"><i class="bi bi-person"></i> {{ $transaksi->anggota->nama }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge @if($transaksi->status=='dipinjam') bg-warning @elseif($transaksi->status=='dikembalikan') bg-success @else bg-danger @endif">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                                <br><small class="text-muted">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size:3rem;opacity:0.3;"></i>
                            <p class="mt-2 mb-0">Belum ada transaksi</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── CHART + QUICK ACTIONS ── --}}
    <div class="row g-3">
        <div class="col-lg-8 dash-card-anim delay-2">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-pie-chart-fill text-success"></i> Distribusi Kategori Buku
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="kategoriChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 dash-card-anim delay-3">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header border-0">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-fill text-warning"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Transaksi Baru
                        </a>
                        <a href="{{ route('buku.create') }}" class="btn btn-success">
                            <i class="bi bi-book"></i> Tambah Buku
                        </a>
                        <a href="{{ route('anggota.create') }}" class="btn btn-info text-white">
                            <i class="bi bi-person-plus"></i> Tambah Anggota
                        </a>
                        <a href="{{ route('transaksi.index') }}?status=dipinjam" class="btn btn-warning">
                            <i class="bi bi-list-check"></i> Peminjaman Aktif
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header border-0" style="background:var(--accent-primary) !important;">
                    <h6 class="mb-0 text-white"><i class="bi bi-info-circle"></i> Informasi Sistem</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><i class="bi bi-calendar-check"></i> <strong>Total Koleksi:</strong> {{ $totalBuku }} buku</p>
                    <p class="small mb-2"><i class="bi bi-people"></i> <strong>Total Anggota:</strong> {{ $totalAnggota }} siswa</p>
                    <p class="small mb-2"><i class="bi bi-arrow-repeat"></i> <strong>Aktif:</strong> {{ $totalPeminjaman }} peminjaman</p>
                    <p class="small mb-0"><i class="bi bi-cash"></i> <strong>Denda:</strong> Rp {{ number_format($totalDenda) }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    /* ── Doughnut Chart ── */
    const kategoriData = @json(\App\Models\Buku::selectRaw('kategori, COUNT(*) as total')
        ->whereNotNull('kategori')->groupBy('kategori')->pluck('total', 'kategori'));
    const ctx = document.getElementById('kategoriChart');
    if (ctx && Object.keys(kategoriData).length > 0) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(kategoriData),
                datasets: [{
                    label: 'Jumlah Buku',
                    data: Object.values(kategoriData),
                    backgroundColor: [
                        'rgba(20,184,166,0.85)','rgba(13,148,136,0.85)',
                        'rgba(16,185,129,0.85)','rgba(245,158,11,0.85)',
                        'rgba(239,68,68,0.85)','rgba(59,130,246,0.85)',
                        'rgba(168,85,247,0.85)','rgba(236,72,153,0.85)'
                    ],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: { animateScale: true, animateRotate: true, duration: 900 },
                plugins: {
                    legend: { position:'right', labels:{ color:'#cbd5e1', padding:14 } },
                    tooltip: {
                        callbacks: {
                            label: function(c) { return c.label + ': ' + c.parsed + ' buku'; }
                        }
                    }
                }
            }
        });
    } else if (ctx) {
        ctx.parentElement.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-inbox" style="font-size:3rem;opacity:0.2;"></i><p class="mt-3">Belum ada data kategori</p></div>';
    }

    /* ── Number counter animation ── */
    document.querySelectorAll('.dash-stat-row h2, .dash-sec-row h4').forEach(function(el) {
        const raw = el.textContent.trim();
        const num = parseInt(raw.replace(/\D/g,''));
        if (!num || num < 2) return;
        const prefix = raw.match(/^[^0-9]*/)?.[0] || '';
        const suffix = raw.match(/[^0-9]*$/)?.[0] || '';
        let current = 0;
        const step = Math.ceil(num / 30);
        el.textContent = prefix + '0' + suffix;
        const t = setInterval(function() {
            current = Math.min(current + step, num);
            el.textContent = prefix + current.toLocaleString('id') + suffix;
            if (current >= num) clearInterval(t);
        }, 30);
    });
})();
</script>
@endpush
