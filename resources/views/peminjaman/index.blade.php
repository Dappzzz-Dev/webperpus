<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h3 fw-bold" style="color: var(--text-primary); mb-0">Peminjaman Saya</h2>
                <p class="text-muted mb-0">Kelola peminjaman buku Anda</p>
            </div>
            @if(auth()->user()->canBorrow())
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Pinjam Buku Baru
                </a>
            @else
                <button class="btn btn-secondary" disabled>
                    <i class="bi bi-x-circle"></i> Limit Tercapai (3/3)
                </button>
            @endif
        </div>
    </x-slot>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <small class="text-muted">Total</small>
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0">{{ $stats['total'] }}</h3>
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
                            <small class="text-muted">Aktif</small>
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0 text-warning">{{ $stats['aktif'] }}</h3>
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
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0 text-danger">{{ $stats['terlambat'] }}</h3>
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
                            <small class="text-muted">Selesai</small>
                            <h3 class="fw-bold" style="color: var(--text-primary); mb-0 text-success">{{ $stats['selesai'] }}</h3>
                        </div>
                        <i class="bi bi-check-circle text-success" style="font-size: 2rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $transaksi)
                            <tr class="{{ $transaksi->isTerlambat() ? 'table-warning' : '' }}">
                                <td>
                                    <strong>{{ $transaksi->buku->judul }}</strong>
                                    <br><small class="text-muted">{{ $transaksi->buku->pengarang }}</small>
                                </td>
                                <td>{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                <td>
                                    {{ $transaksi->batas_kembali->format('d M Y') }}
                                    @if($transaksi->isTerlambat())
                                        <br><small class="text-danger">
                                            <i class="bi bi-exclamation-triangle"></i> Terlambat!
                                        </small>
                                    @elseif($transaksi->status === 'dipinjam')
                                        <br><small class="text-muted">
                                            Sisa: {{ $transaksi->hariTersisa() }} hari
                                        </small>
                                    @endif
                                </td>
                                <td>{{ $transaksi->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    <span class="badge
                                            @if($transaksi->status === 'dipinjam') bg-warning
                                            @elseif($transaksi->status === 'dikembalikan') bg-success
                                            @else bg-danger
                                            @endif">
                                        {{ ucfirst($transaksi->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($transaksi->denda > 0)
                                        <span class="text-danger fw-bold">Rp {{ number_format($transaksi->denda) }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('peminjaman.show', $transaksi->id) }}" class="btn btn-sm btn-info"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($transaksi->status === 'dipinjam')
                                            <form action="{{ route('peminjaman.kembalikan', $transaksi->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Kembalikan buku ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Kembalikan">
                                                    <i class="bi bi-arrow-return-left"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.2;"></i>
                                    <p class="mt-3 mb-2">Belum ada riwayat peminjaman</p>
                                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                                        Pinjam Buku Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $transaksis->links() }}
        </div>
    </div>

    <!-- Info -->
    <div class="alert alert-info mt-3">
        <h6><i class="bi bi-info-circle"></i> Informasi:</h6>
        <ul class="mb-0 small">
            <li>Maksimal: 3 buku aktif</li>
            <li>Durasi: 1-14 hari</li>
            <li>Denda: Rp 1.000/hari</li>
        </ul>
    </div>
</x-app-layout>