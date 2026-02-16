<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">Katalog Buku</h2>
                <p class="text-muted mb-0">Temukan buku yang ingin kamu pinjam</p>
            </div>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Pinjam Buku
            </a>
        </div>
    </x-slot>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Total Koleksi</small>
                            <h3 class="fw-bold mb-0" style="color: var(--text-primary);">{{ \App\Models\Buku::count() }}</h3>
                        </div>
                        <i class="bi bi-book text-primary" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Tersedia</small>
                            <h3 class="fw-bold mb-0 text-success">{{ \App\Models\Buku::where('stok', '>', 0)->count() }}</h3>
                        </div>
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Stok Habis</small>
                            <h3 class="fw-bold mb-0 text-danger">{{ \App\Models\Buku::where('stok', 0)->count() }}</h3>
                        </div>
                        <i class="bi bi-x-circle text-danger" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Kategori</small>
                            <h3 class="fw-bold mb-0 text-info">{{ \App\Models\Buku::distinct('kategori')->count() }}</h3>
                        </div>
                        <i class="bi bi-grid text-info" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <!-- Search & Filter -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="bi bi-search" style="color: var(--text-muted);"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                            placeholder="Cari judul, pengarang, penerbit, atau ISBN..."
                            value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">📂 Semua Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        @if(request('search') || request('kategori'))
                            <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background-color: #f1f5f9;">
                        <tr>
                            <th style="color: #1e293b;" width="50">#</th>
                            <th style="color: #1e293b;">Buku</th>
                            <th style="color: #1e293b;">Kategori</th>
                            <th style="color: #1e293b;">Penerbit</th>
                            <th style="color: #1e293b;">Tahun</th>
                            <th style="color: #1e293b;" width="80">Stok</th>
                            <th style="color: #1e293b;" width="100">Status</th>
                            <th style="color: #1e293b;" width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bukus as $index => $buku)
                            <tr>
                                <td style="color: #1e293b;">{{ $bukus->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="rounded p-2"
                                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                <i class="bi bi-book text-white"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold" style="color: #1e293b;">{{ $buku->judul }}</h6>
                                            <small style="color: #475569;">
                                                <i class="bi bi-person"></i> {{ $buku->pengarang }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($buku->kategori)
                                        <span class="badge bg-dark text-white">{{ $buku->kategori }}</span>
                                    @else
                                        <small style="color: #64748b;">-</small>
                                    @endif
                                </td>
                                <td style="color: #334155;">{{ $buku->penerbit }}</td>
                                <td style="color: #334155;">{{ $buku->tahun_terbit }}</td>
                                <td>
                                    <span class="badge {{ $buku->stok > 5 ? 'bg-success' : ($buku->stok > 0 ? 'bg-warning' : 'bg-danger') }}">
                                        {{ $buku->stok }}
                                    </span>
                                </td>
                                <td>
                                    @if($buku->tersedia())
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Tersedia
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="bi bi-x-circle"></i> Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{-- Hanya tombol Detail untuk user --}}
                                    <a href="{{ route('katalog.show', $buku) }}"
                                        class="btn btn-sm btn-info" title="Lihat Detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.2;"></i>
                                    <p class="mt-3 mb-0">Tidak ada buku yang ditemukan</p>
                                    @if(request('search') || request('kategori'))
                                        <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-outline-primary mt-2">
                                            <i class="bi bi-x-circle"></i> Hapus Filter
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small" style="color: #475569;">
                    Menampilkan {{ $bukus->firstItem() ?? 0 }} - {{ $bukus->lastItem() ?? 0 }}
                    dari {{ $bukus->total() }} buku
                </div>
                <div>
                    {{ $bukus->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
