<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold mb-0" style="color: var(--text-primary);">Detail Buku</h2>
            <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    </x-slot>

    <div class="row g-4">
        <!-- Kolom Kiri: Cover & Status -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="p-5 rounded mb-3"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="bi bi-book text-white" style="font-size: 8rem;"></i>
                    </div>

                    <h5 class="fw-bold mb-3" style="color: #1e293b;">Status Buku</h5>

                    <div class="d-grid gap-2 mb-3">
                        @if($buku->tersedia())
                            <span class="badge bg-success p-3 fs-6">
                                <i class="bi bi-check-circle-fill"></i> Tersedia untuk Dipinjam
                            </span>
                        @else
                            <span class="badge bg-danger p-3 fs-6">
                                <i class="bi bi-x-circle-fill"></i> Stok Habis
                            </span>
                        @endif
                    </div>

                    <hr>

                    <div class="text-start">
                        <p class="mb-2">
                            <strong style="color: #334155;">Total Stok:</strong><br>
                            <span class="badge bg-primary">{{ $buku->stok }} buku</span>
                        </p>
                        <p class="mb-2">
                            <strong style="color: #334155;">Stok Tersedia:</strong><br>
                            <span class="badge bg-success">{{ $buku->stokTersedia() }} buku</span>
                        </p>
                        <p class="mb-0">
                            <strong style="color: #334155;">Sedang Dipinjam:</strong><br>
                            <span class="badge bg-warning text-dark">{{ $buku->sedangDipinjam() }} buku</span>
                        </p>
                    </div>

                    <hr>

                    {{-- Tombol Pinjam untuk User --}}
                    @if($buku->tersedia())
                        @php
                            $user = auth()->user();
                            $sudahPinjamBuku = false;
                            if ($user->anggota_id) {
                                $sudahPinjamBuku = \App\Models\Transaksi::where('anggota_id', $user->anggota_id)
                                    ->where('buku_id', $buku->id)
                                    ->where('status', 'dipinjam')
                                    ->exists();
                            }
                        @endphp
                        @if(!$user->anggota_id)
                            <div class="alert alert-warning text-start py-2 px-3">
                                <small><i class="bi bi-exclamation-triangle"></i> Anda belum terdaftar sebagai anggota. Hubungi admin.</small>
                            </div>
                        @elseif($sudahPinjamBuku)
                            <div class="alert alert-info text-start py-2 px-3">
                                <small><i class="bi bi-info-circle"></i> Anda sudah meminjam buku ini.</small>
                            </div>
                        @elseif(!$user->canBorrow())
                            <div class="alert alert-warning text-start py-2 px-3">
                                <small><i class="bi bi-exclamation-triangle"></i> Slot pinjam penuh (maks. 3 buku).</small>
                            </div>
                        @else
                            <a href="{{ route('peminjaman.create') }}?buku_id={{ $buku->id }}"
                                class="btn btn-primary w-100">
                                <i class="bi bi-book-half"></i> Pinjam Buku Ini
                            </a>
                        @endif
                    @else
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="bi bi-x-circle"></i> Stok Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Informasi Detail -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle text-primary"></i> Informasi Buku
                    </h5>
                </div>
                <div class="card-body">
                    <h3 class="fw-bold mb-3" style="color: #1e293b;">{{ $buku->judul }}</h3>

                    @if($buku->kategori)
                        <span class="badge bg-dark text-white mb-3">
                            <i class="bi bi-tag"></i> {{ $buku->kategori }}
                        </span>
                    @endif

                    <table class="table table-borderless">
                        <tr>
                            <th width="180" style="color: #334155;">Pengarang</th>
                            <td style="color: #1e293b;">: <strong>{{ $buku->pengarang }}</strong></td>
                        </tr>
                        <tr>
                            <th style="color: #334155;">Penerbit</th>
                            <td style="color: #1e293b;">: {{ $buku->penerbit }}</td>
                        </tr>
                        <tr>
                            <th style="color: #334155;">Tahun Terbit</th>
                            <td style="color: #1e293b;">: {{ $buku->tahun_terbit }}</td>
                        </tr>
                        @if($buku->isbn)
                            <tr>
                                <th style="color: #334155;">ISBN</th>
                                <td style="color: #1e293b;">: <code style="color: #1e293b; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">{{ $buku->isbn }}</code></td>
                            </tr>
                        @endif
                        <tr>
                            <th style="color: #334155;">Ditambahkan</th>
                            <td style="color: #1e293b;">: {{ $buku->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>

                    @if($buku->deskripsi)
                        <hr>
                        <h6 class="fw-bold" style="color: #1e293b;">Deskripsi:</h6>
                        <p style="color: #334155;">{{ $buku->deskripsi }}</p>
                    @endif
                </div>
            </div>

            <!-- Info Peminjaman (tanpa data peminjam lain - privasi) -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-info-circle text-info"></i> Informasi Ketersediaan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4 text-center">
                            <div class="p-3 rounded" style="background: #e2e8f0;">
                                <h4 class="fw-bold mb-1" style="color: #3b82f6;">{{ $buku->stok }}</h4>
                                <small style="color: #475569;">Total Stok</small>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-3 rounded" style="background: #e2e8f0;">
                                <h4 class="fw-bold mb-1" style="color: #10b981;">{{ $buku->stokTersedia() }}</h4>
                                <small style="color: #475569;">Tersedia</small>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-3 rounded" style="background: #e2e8f0;">
                                <h4 class="fw-bold mb-1" style="color: #f59e0b;">{{ $buku->sedangDipinjam() }}</h4>
                                <small style="color: #475569;">Sedang Dipinjam</small>
                            </div>
                        </div>
                    </div>

                    @if(!$buku->tersedia())
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="bi bi-clock"></i>
                            Buku sedang tidak tersedia. Cek kembali nanti atau jelajahi buku lain di katalog.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
