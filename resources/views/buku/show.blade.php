<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold" style="color: var(--text-primary); mb-0">Detail Buku</h2>
            <div class="btn-group">
                <a href="{{ route('buku.edit', $buku) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="p-5 rounded mb-3"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="bi bi-book text-white" style="font-size: 8rem;"></i>
                    </div>

                    <h5 class="fw-bold mb-3">Status Buku</h5>

                    <div class="d-grid gap-2">
                        @if($buku->tersedia())
                            <span class="badge bg-success p-3">
                                <i class="bi bi-check-circle-fill"></i> Tersedia
                            </span>
                        @else
                            <span class="badge bg-danger p-3">
                                <i class="bi bi-x-circle-fill"></i> Stok Habis
                            </span>
                        @endif
                    </div>

                    <hr>

                    <div class="text-start">
                        <p class="mb-2">
                            <strong>Total Stok:</strong><br>
                            <span class="badge bg-primary">{{ $buku->stok }} buku</span>
                        </p>
                        <p class="mb-2">
                            <strong>Tersedia:</strong><br>
                            <span class="badge bg-success">{{ $buku->stokTersedia() }} buku</span>
                        </p>
                        <p class="mb-0">
                            <strong>Sedang Dipinjam:</strong><br>
                            <span class="badge bg-warning">{{ $buku->sedangDipinjam() }} buku</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle text-primary"></i> Informasi Lengkap
                    </h5>
                </div>
                <div class="card-body">
                    <h3 class="fw-bold" style="color: var(--text-primary); mb-3">{{ $buku->judul }}</h3>

                    @if($buku->kategori)
                        <span class="badge bg-light text-dark border mb-3">
                            <i class="bi bi-tag"></i> {{ $buku->kategori }}
                        </span>
                    @endif

                    <table class="table table-borderless">
                        <tr>
                            <th width="180">Pengarang</th>
                            <td>: <strong>{{ $buku->pengarang }}</strong></td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td>: {{ $buku->penerbit }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td>: {{ $buku->tahun_terbit }}</td>
                        </tr>
                        @if($buku->isbn)
                            <tr>
                                <th>ISBN</th>
                                <td>: <code>{{ $buku->isbn }}</code></td>
                            </tr>
                        @endif
                        <tr>
                            <th>Dibuat</th>
                            <td>: {{ $buku->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Update</th>
                            <td>: {{ $buku->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>

                    @if($buku->deskripsi)
                        <hr>
                        <h6 class="fw-bold">Deskripsi:</h6>
                        <p class="text-muted">{{ $buku->deskripsi }}</p>
                    @endif
                </div>
            </div>

            <!-- Riwayat Peminjaman -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history text-info"></i>
                        Riwayat Peminjaman ({{ $buku->transaksis->count() }} transaksi)
                    </h6>
                </div>
                <div class="card-body">
                    @if($buku->transaksis->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Batas Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($buku->transaksis->take(10) as $transaksi)
                                        <tr>
                                            <td>{{ $transaksi->anggota->nama }}</td>
                                            <td>{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                            <td>{{ $transaksi->batas_kembali->format('d M Y') }}</td>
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
                    @else
                        <p class="text-muted text-center mb-0">Belum pernah dipinjam</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>