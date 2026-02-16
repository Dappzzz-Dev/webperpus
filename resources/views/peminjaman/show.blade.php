<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold" style="color: var(--text-primary); mb-0">Detail Peminjaman</h2>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-8">
            <!-- Info Buku -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-book text-primary"></i> Informasi Buku
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex">
                        <div class="me-4">
                            <div class="p-4 rounded"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-book text-white" style="font-size: 4rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="fw-bold mb-2">{{ $transaksi->buku->judul }}</h4>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="120">Pengarang</th>
                                    <td>: {{ $transaksi->buku->pengarang }}</td>
                                </tr>
                                <tr>
                                    <th>Penerbit</th>
                                    <td>: {{ $transaksi->buku->penerbit }}</td>
                                </tr>
                                <tr>
                                    <th>Tahun Terbit</th>
                                    <td>: {{ $transaksi->buku->tahun_terbit }}</td>
                                </tr>
                                @if($transaksi->buku->kategori)
                                    <tr>
                                        <th>Kategori</th>
                                        <td>: <span
                                                class="badge bg-light text-dark border">{{ $transaksi->buku->kategori }}</span>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Peminjaman -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle text-info"></i> Detail Peminjaman
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="180">Tanggal Pinjam</th>
                            <td>: {{ $transaksi->tanggal_pinjam->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Batas Kembali</th>
                            <td>
                                : {{ $transaksi->batas_kembali->format('d F Y') }}
                                @if($transaksi->status === 'dipinjam')
                                    @if($transaksi->isTerlambat())
                                        <span class="badge bg-danger ms-2">
                                            <i class="bi bi-exclamation-triangle"></i> Terlambat
                                            {{ abs($transaksi->hariTersisa()) }} hari
                                        </span>
                                    @else
                                        <span class="badge bg-success ms-2">
                                            <i class="bi bi-clock"></i> Sisa {{ $transaksi->hariTersisa() }} hari
                                        </span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @if($transaksi->tanggal_kembali)
                            <tr>
                                <th>Tanggal Kembali</th>
                                <td>: {{ $transaksi->tanggal_kembali->format('d F Y') }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Durasi Peminjaman</th>
                            <td>: {{ $transaksi->tanggal_pinjam->diffInDays($transaksi->batas_kembali) }} hari</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                : <span class="badge
                                    @if($transaksi->status === 'dipinjam') bg-warning
                                    @elseif($transaksi->status === 'dikembalikan') bg-success
                                    @else bg-danger
                                    @endif">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                            </td>
                        </tr>
                        @if($transaksi->denda > 0)
                            <tr>
                                <th>Denda</th>
                                <td>
                                    : <span class="text-danger fw-bold fs-5">
                                        Rp {{ number_format($transaksi->denda) }}
                                    </span>
                                </td>
                            </tr>
                        @endif
                    </table>

                    @if($transaksi->catatan)
                        <hr>
                        <h6 class="fw-bold">Catatan:</h6>
                        <p class="text-muted mb-0">{{ $transaksi->catatan }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Action -->
        <div class="col-md-4">
            <!-- Status Card -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold">Status Peminjaman</h6>
                </div>
                <div class="card-body text-center">
                    @if($transaksi->status === 'dipinjam')
                        @if($transaksi->isTerlambat())
                            <i class="bi bi-exclamation-triangle text-danger" style="font-size: 4rem;"></i>
                            <h5 class="mt-3 mb-2 text-danger">Terlambat!</h5>
                            <p class="text-muted small mb-3">
                                Sudah melewati batas {{ abs($transaksi->hariTersisa()) }} hari
                            </p>
                        @else
                            <i class="bi bi-book-half text-warning" style="font-size: 4rem;"></i>
                            <h5 class="mt-3 mb-2 text-warning">Sedang Dipinjam</h5>
                            <p class="text-muted small mb-3">
                                Sisa waktu: <strong>{{ $transaksi->hariTersisa() }} hari</strong>
                            </p>
                        @endif

                        <form action="{{ route('peminjaman.kembalikan', $transaksi->id) }}" method="POST"
                            onsubmit="return confirm('Kembalikan buku ini sekarang?')">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-arrow-return-left"></i> Kembalikan Buku
                            </button>
                        </form>
                    @else
                        <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                        <h5 class="mt-3 mb-2 text-success">Sudah Dikembalikan</h5>
                        <p class="text-muted small mb-0">
                            Dikembalikan pada {{ $transaksi->tanggal_kembali->format('d M Y') }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Info Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white border-0">
                    <h6 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informasi Penting
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2">
                        <i class="bi bi-calendar-check"></i>
                        <strong>Durasi:</strong> {{ $transaksi->tanggal_pinjam->diffInDays($transaksi->batas_kembali) }}
                        hari
                    </p>
                    <p class="small mb-2">
                        <i class="bi bi-cash"></i>
                        <strong>Denda:</strong> Rp 1.000/hari
                    </p>
                    <p class="small mb-0">
                        <i class="bi bi-telephone"></i>
                        <strong>Bantuan:</strong> Hubungi perpustakaan
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>