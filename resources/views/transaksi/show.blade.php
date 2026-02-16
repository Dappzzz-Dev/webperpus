<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold" style="color: var(--text-primary); mb-0">Detail Transaksi</h2>
            <div class="btn-group">
                @if($transaksi->status === 'dipinjam')
                    <a href="{{ route('transaksi.edit', $transaksi) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('transaksi.kembalikan', $transaksi->id) }}"
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Proses pengembalian buku ini?')">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                        </button>
                    </form>
                @endif
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row g-4">
        <!-- SIDEBAR (Kiri) -->
        <div class="col-md-4">
            <!-- Status Card -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body text-center">
                    @if($transaksi->status === 'dipinjam')
                        @if($transaksi->isTerlambat())
                            <i class="bi bi-exclamation-triangle text-danger" style="font-size: 5rem;"></i>
                            <h5 class="mt-3 text-danger">Terlambat!</h5>
                            <p class="text-muted mb-0">{{ abs($transaksi->hariTersisa()) }} hari</p>
                        @else
                            <i class="bi bi-book-half text-warning" style="font-size: 5rem;"></i>
                            <h5 class="mt-3 text-warning">Sedang Dipinjam</h5>
                            <p class="text-muted mb-0">Sisa {{ $transaksi->hariTersisa() }} hari</p>
                        @endif
                    @else
                        <i class="bi bi-check-circle text-success" style="font-size: 5rem;"></i>
                        <h5 class="mt-3 text-success">Sudah Dikembalikan</h5>
                        <p class="text-muted mb-0">{{ $transaksi->tanggal_kembali?->format('d M Y') }}</p>
                    @endif
                </div>
            </div>

            <!-- Card Denda -->
            @if($transaksi->denda > 0)
                <div class="card border-0 shadow-sm border-start border-danger border-4 mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-danger">
                            <i class="bi bi-cash-coin"></i> Denda Keterlambatan
                        </h6>
                        <h3 class="text-danger fw-bold mb-3">
                            Rp {{ number_format($transaksi->denda) }}
                        </h3>

                        <!-- Form Update Denda -->
                        <form action="{{ route('transaksi.updateDenda', $transaksi->id) }}"
                              method="POST" class="mb-2">
                            @csrf
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="denda" class="form-control"
                                       value="{{ $transaksi->denda }}" min="0" step="1000">
                                <button type="submit" class="btn btn-primary" title="Update Denda">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </div>
                            <small class="text-muted">Update nominal denda</small>
                        </form>

                        <hr>

                        <!-- Bayar Denda -->
                        <form action="{{ route('transaksi.bayarDenda', $transaksi->id) }}"
                              method="POST"
                              onsubmit="return confirm('Tandai denda sudah dibayar?')">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="bi bi-check-circle"></i> Tandai Sudah Bayar
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- ⭐ CARD SIMULASI KETERLAMBATAN (TESTING MODE) -->
            @if($transaksi->status === 'dipinjam')
                <div class="card border-0 shadow-sm border-start border-warning border-4 mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-warning">
                            <i class="bi bi-clock-history"></i> Testing Mode
                        </h6>
                        <p class="small text-muted mb-3">
                            Simulasi keterlambatan untuk demo/testing denda
                        </p>

                        <!-- Simulasi 3 Hari -->
                        <form action="{{ route('transaksi.simulasiTerlambat', $transaksi->id) }}"
                              method="POST" class="mb-2"
                              onsubmit="return confirm('Simulasi keterlambatan 3 hari?\n\nBatas kembali akan diubah menjadi 3 hari yang lalu.')">
                            @csrf
                            <input type="hidden" name="hari" value="3">
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="bi bi-fast-forward"></i> Terlambat 3 Hari
                                <small class="d-block">(Denda Rp 3.000)</small>
                            </button>
                        </form>

                        <!-- Simulasi 5 Hari -->
                        <form action="{{ route('transaksi.simulasiTerlambat', $transaksi->id) }}"
                              method="POST" class="mb-2"
                              onsubmit="return confirm('Simulasi keterlambatan 5 hari?\n\nBatas kembali akan diubah menjadi 5 hari yang lalu.')">
                            @csrf
                            <input type="hidden" name="hari" value="5">
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="bi bi-fast-forward"></i> Terlambat 5 Hari
                                <small class="d-block">(Denda Rp 5.000)</small>
                            </button>
                        </form>

                        <!-- Simulasi 10 Hari -->
                        <form action="{{ route('transaksi.simulasiTerlambat', $transaksi->id) }}"
                              method="POST" class="mb-3"
                              onsubmit="return confirm('Simulasi keterlambatan 10 hari?\n\nBatas kembali akan diubah menjadi 10 hari yang lalu.')">
                            @csrf
                            <input type="hidden" name="hari" value="10">
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="bi bi-fast-forward-fill"></i> Terlambat 10 Hari
                                <small class="d-block">(Denda Rp 10.000)</small>
                            </button>
                        </form>

                        <hr>

                        <!-- Reset Simulasi -->
                        <form action="{{ route('transaksi.resetSimulasi', $transaksi->id) }}"
                              method="POST"
                              onsubmit="return confirm('Reset ke status normal?\n\nTransaksi akan dikembalikan ke kondisi normal (sisa 3 hari).')">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="bi bi-arrow-clockwise"></i> Reset ke Normal
                            </button>
                        </form>

                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle"></i> Fitur ini hanya untuk testing/demo
                        </small>
                    </div>
                </div>
            @endif

            <!-- Info Peminjam -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-person-circle"></i> Informasi Peminjam
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Nama:</strong><br>
                        {{ $transaksi->anggota->nama }}
                    </p>
                    <p class="mb-2">
                        <strong>NIS:</strong><br>
                        {{ $transaksi->anggota->no_induk }}
                    </p>
                    <p class="mb-2">
                        <strong>Kelas:</strong><br>
                        {{ $transaksi->anggota->kelas }}
                    </p>
                    @if($transaksi->anggota->email)
                        <p class="mb-2">
                            <strong>Email:</strong><br>
                            <a href="mailto:{{ $transaksi->anggota->email }}">{{ $transaksi->anggota->email }}</a>
                        </p>
                    @endif
                    @if($transaksi->anggota->telepon)
                        <p class="mb-0">
                            <strong>Telepon:</strong><br>
                            <a href="tel:{{ $transaksi->anggota->telepon }}">{{ $transaksi->anggota->telepon }}</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT (Kanan) -->
        <div class="col-md-8">
            <!-- Info Buku -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-book text-primary"></i> Informasi Buku
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <!-- Book Cover -->
                            <div class="p-4 rounded text-center mb-3"
                                 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-book text-white" style="font-size: 4rem;"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h4 class="fw-bold mb-3">{{ $transaksi->buku->judul }}</h4>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th width="150">Pengarang</th>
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
                                @if($transaksi->buku->isbn)
                                    <tr>
                                        <th>ISBN</th>
                                        <td>: <code>{{ $transaksi->buku->isbn }}</code></td>
                                    </tr>
                                @endif
                                @if($transaksi->buku->kategori)
                                    <tr>
                                        <th>Kategori</th>
                                        <td>: <span class="badge bg-light text-dark border">{{ $transaksi->buku->kategori }}</span></td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>Stok Saat Ini</th>
                                    <td>: <span class="badge {{ $transaksi->buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $transaksi->buku->stok }} buku
                                    </span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Transaksi -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle text-info"></i> Detail Transaksi
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">ID Transaksi</th>
                            <td>: <code>#{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</code></td>
                        </tr>
                        <tr>
                            <th>Tanggal Pinjam</th>
                            <td>: {{ $transaksi->tanggal_pinjam->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Batas Kembali</th>
                            <td>
                                : {{ $transaksi->batas_kembali->format('d F Y') }}
                                @if($transaksi->status === 'dipinjam')
                                    @if($transaksi->isTerlambat())
                                        <span class="badge bg-danger ms-2">
                                            <i class="bi bi-exclamation-triangle"></i> Terlambat {{ abs($transaksi->hariTersisa()) }} hari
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
                        @if($transaksi->denda > 0 || $transaksi->status !== 'dipinjam')
                            <tr>
                                <th>Denda</th>
                                <td>
                                    : @if($transaksi->denda > 0)
                                        <span class="text-danger fw-bold fs-5">Rp {{ number_format($transaksi->denda) }}</span>
                                    @else
                                        <span class="text-success">Tidak ada denda</span>
                                    @endif
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <th>Diproses oleh</th>
                            <td>: {{ $transaksi->user->name }} ({{ ucfirst($transaksi->user->role) }})</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>: {{ $transaksi->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Update</th>
                            <td>: {{ $transaksi->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>

                    @if($transaksi->catatan)
                        <hr>
                        <h6 class="fw-bold">
                            <i class="bi bi-journal-text"></i> Catatan:
                        </h6>
                        <div class="alert alert-light border">
                            {{ $transaksi->catatan }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Timeline (Optional - untuk visualisasi) -->
            @if($transaksi->status !== 'dipinjam')
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-header bg-white border-0">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-clock-history"></i> Timeline Transaksi
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <!-- Peminjaman -->
                            <div class="d-flex mb-3">
                                <div class="me-3">
                                    <div class="bg-primary rounded-circle p-2" style="width: 40px; height: 40px;">
                                        <i class="bi bi-bookmark-plus text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-1">Dipinjam</h6>
                                    <p class="text-muted small mb-0">{{ $transaksi->tanggal_pinjam->format('d F Y, H:i') }}</p>
                                </div>
                            </div>

                            <!-- Pengembalian -->
                            @if($transaksi->tanggal_kembali)
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-success rounded-circle p-2" style="width: 40px; height: 40px;">
                                            <i class="bi bi-check-circle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Dikembalikan</h6>
                                        <p class="text-muted small mb-0">{{ $transaksi->tanggal_kembali->format('d F Y, H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Info Alert -->
    <div class="alert alert-info border-0 mt-4">
        <h6 class="alert-heading">
            <i class="bi bi-info-circle"></i> Informasi
        </h6>
        <ul class="mb-0 small">
            <li>Transaksi ini {{ $transaksi->status === 'dipinjam' ? 'masih aktif dan dapat diedit' : 'sudah selesai dan tidak dapat diedit' }}</li>
            <li>Denda keterlambatan: <strong>Rp 1.000 per hari</strong></li>
            @if($transaksi->status === 'dipinjam')
                <li>Gunakan fitur <strong>Testing Mode</strong> untuk simulasi keterlambatan (untuk demo/testing)</li>
            @endif
            <li>Stok buku akan otomatis {{ $transaksi->status === 'dipinjam' ? 'dikembalikan saat pengembalian' : 'telah dikembalikan' }}</li>
        </ul>
    </div>
</x-app-layout>