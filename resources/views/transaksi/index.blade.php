<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold" style="color: var(--text-primary); mb-0">Kelola Transaksi</h2>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Transaksi Baru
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
                            <small class="text-muted">Total Transaksi</small>
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0">{{ \App\Models\Transaksi::count() }}</h3>
                        </div>
                        <i class="bi bi-journal-text text-primary" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Sedang Dipinjam</small>
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0 text-warning">
                                {{ \App\Models\Transaksi::where('status', 'dipinjam')->count() }}</h3>
                        </div>
                        <i class="bi bi-book-half text-warning" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Terlambat</small>
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0 text-danger">
                                {{ \App\Models\Transaksi::where('status', 'dipinjam')
    ->where('batas_kembali', '<', now())->count() }}
                            </h3>
                        </div>
                        <i class="bi bi-exclamation-triangle text-danger" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Dikembalikan</small>
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0 text-success">
                                {{ \App\Models\Transaksi::where('status', 'dikembalikan')->count() }}</h3>
                        </div>
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem; opacity: 0.3;"></i>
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
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari buku atau nama anggota..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">📊 Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>
                            Dikembalikan</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        @if(request('search') || request('status'))
                            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $index => $item)
                            <tr class="{{ $item->isTerlambat() && $item->status === 'dipinjam' ? 'table-warning' : '' }}">
                                <td>{{ $transaksis->firstItem() + $index }}</td>
                                <td>
                                    <strong>{{ Str::limit($item->buku->judul, 40) }}</strong>
                                    <br><small class="text-muted">{{ $item->buku->pengarang }}</small>
                                </td>
                                <td>
                                    <strong>{{ $item->anggota->nama }}</strong>
                                    <br><small class="text-muted">{{ $item->anggota->kelas }}</small>
                                </td>
                                <td>{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                                <td>
                                    {{ $item->batas_kembali->format('d M Y') }}
                                    @if($item->isTerlambat() && $item->status === 'dipinjam')
                                        <br><small class="text-danger">
                                            <i class="bi bi-exclamation-triangle"></i> Terlambat!
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge
                                            @if($item->status === 'dipinjam') bg-warning
                                            @elseif($item->status === 'dikembalikan') bg-success
                                            @else bg-danger
                                            @endif">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->denda > 0)
                                        <span class="text-danger fw-bold">Rp {{ number_format($item->denda) }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('transaksi.show', $item) }}" class="btn btn-sm btn-info"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if($item->status === 'dipinjam')
                                            <a href="{{ route('transaksi.edit', $item) }}" class="btn btn-sm btn-warning"
                                                title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('transaksi.kembalikan', $item->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Kembalikan">
                                                    <i class="bi bi-arrow-return-left"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('transaksi.destroy', $item) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok buku akan dikembalikan jika masih aktif.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.2;"></i>
                                    <p class="mt-3 mb-0">Tidak ada data transaksi</p>
                                    <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-primary mt-2">
                                        <i class="bi bi-plus-circle"></i> Buat Transaksi
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted small">
                    Menampilkan {{ $transaksis->firstItem() ?? 0 }} - {{ $transaksis->lastItem() ?? 0 }}
                    dari {{ $transaksis->total() }} transaksi
                </div>
                <div>
                    {{ $transaksis->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Info Alert -->
    <div class="alert alert-info border-0 mt-3">
        <h6 class="alert-heading">
            <i class="bi bi-info-circle"></i> Informasi
        </h6>
        <ul class="mb-0 small">
            <li>Gunakan tombol <span class="badge bg-success"><i class="bi bi-arrow-return-left"></i></span> untuk
                memproses pengembalian</li>
            <li>Sistem akan otomatis menghitung denda jika terlambat (Rp 1.000/hari)</li>
            <li>Stok buku akan otomatis dikembalikan saat pengembalian</li>
            <li>Transaksi yang sudah dikembalikan tidak bisa diedit</li>
        </ul>
    </div>
</x-app-layout>