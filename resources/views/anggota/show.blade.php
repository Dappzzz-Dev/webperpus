<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold mb-0" style="color: var(--text-primary);">Detail Anggota</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('anggota.edit', $anggotum) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row g-4">

        {{-- Kolom Kiri --}}
        <div class="col-md-4">

            {{-- Card Profil --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center p-4">
                    <div class="mb-3 rounded d-flex align-items-center justify-content-center mx-auto"
                        style="width:100px;height:100px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);">
                        <i class="bi bi-person-fill text-white" style="font-size:3.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-0" style="color: var(--text-primary);">{{ $anggotum->nama }}</h5>
                    <p class="mb-1" style="color: var(--text-muted);">{{ $anggotum->no_induk }}</p>
                    <span class="badge px-3 py-1" style="background: var(--accent-light); color: var(--accent-primary); border: 1px solid var(--accent-primary);">
                        {{ $anggotum->kelas }}
                    </span>
                </div>
            </div>

            {{-- Card Status Akun Login --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-person-lock" style="color: #3b82f6;"></i>
                    <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">Status Akun Login</h6>
                </div>
                <div class="card-body p-4">
                    @if($anggotum->user)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width:42px;height:42px;background:rgba(16,185,129,0.12);">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold" style="color: var(--text-primary);">Akun Aktif</p>
                                <small style="color: var(--text-muted);">Bisa login ke sistem</small>
                            </div>
                        </div>
                        <div class="p-3 rounded mb-3" style="background: var(--bg-tertiary);">
                            <small class="d-block" style="color: var(--text-muted);">Email Login</small>
                            <span class="fw-semibold" style="color: var(--text-primary); word-break: break-all;">
                                {{ $anggotum->user->email }}
                            </span>
                        </div>
                        <a href="{{ route('anggota.edit', $anggotum) }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-key"></i> Reset Password
                        </a>
                    @else
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width:42px;height:42px;background:rgba(148,163,184,0.1);">
                                <i class="bi bi-person-x fs-5" style="color: var(--text-muted);"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold" style="color: var(--text-secondary);">Belum Ada Akun</p>
                                <small style="color: var(--text-muted);">Tidak bisa login mandiri</small>
                            </div>
                        </div>
                        <a href="{{ route('anggota.edit', $anggotum) }}" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-person-plus"></i> Buat Akun Login
                        </a>
                    @endif
                </div>
            </div>

            {{-- Card Statistik --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">Statistik</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);">Sedang Meminjam</span>
                            <span class="badge bg-warning text-dark">{{ $anggotum->sedangMeminjam() }} buku</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);">Total Peminjaman</span>
                            <strong style="color: var(--text-primary);">{{ $anggotum->totalPinjaman() }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);">Total Denda</span>
                            <strong class="{{ $anggotum->totalDenda() > 0 ? 'text-danger' : '' }}" style="{{ $anggotum->totalDenda() == 0 ? 'color: var(--text-primary)' : '' }}">
                                Rp {{ number_format($anggotum->totalDenda()) }}
                            </strong>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        {{-- Kolom Kanan --}}
        <div class="col-md-8">

            {{-- Info Kontak --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">
                        <i class="bi bi-person-lines-fill" style="color: var(--accent-primary);"></i> Informasi Kontak
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);"><i class="bi bi-envelope me-2"></i>Email</span>
                            <span style="color: var(--text-primary);">{{ $anggotum->email ?? '-' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);"><i class="bi bi-phone me-2"></i>Telepon</span>
                            <span style="color: var(--text-primary);">{{ $anggotum->telepon ?? '-' }}</span>
                        </li>
                        <li class="list-group-item py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);"><i class="bi bi-geo-alt me-2"></i>Alamat</span>
                            <p class="mb-0 mt-1" style="color: var(--text-primary);">{{ $anggotum->alamat ?? '-' }}</p>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Riwayat Peminjaman --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">
                        <i class="bi bi-clock-history text-info"></i>
                        Riwayat Peminjaman
                        <span class="badge ms-1" style="background: var(--bg-tertiary); color: var(--text-muted);">
                            {{ $anggotum->transaksis->count() }}
                        </span>
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background: var(--bg-tertiary);">
                                <tr>
                                    <th style="color: var(--text-secondary); padding: 12px 16px;">Buku</th>
                                    <th style="color: var(--text-secondary);">Tgl Pinjam</th>
                                    <th style="color: var(--text-secondary);">Batas Kembali</th>
                                    <th style="color: var(--text-secondary);">Tgl Kembali</th>
                                    <th style="color: var(--text-secondary);">Status</th>
                                    <th style="color: var(--text-secondary);">Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggotum->transaksis as $transaksi)
                                    <tr>
                                        <td style="color: var(--text-primary); padding: 12px 16px;">
                                            {{ Str::limit($transaksi->buku->judul, 35) }}
                                        </td>
                                        <td style="color: var(--text-secondary);">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                        <td style="color: var(--text-secondary);">{{ $transaksi->batas_kembali->format('d M Y') }}</td>
                                        <td style="color: var(--text-secondary);">{{ $transaksi->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                                        <td>
                                            <span class="badge
                                                @if($transaksi->status == 'dipinjam') bg-warning text-dark
                                                @elseif($transaksi->status == 'dikembalikan') bg-success
                                                @else bg-danger @endif">
                                                {{ ucfirst($transaksi->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($transaksi->denda > 0)
                                                <span class="text-danger fw-semibold">Rp {{ number_format($transaksi->denda) }}</span>
                                            @else
                                                <span style="color: var(--text-muted);">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4" style="color: var(--text-muted);">
                                            <i class="bi bi-inbox opacity-50 d-block fs-3 mb-2"></i>
                                            Belum ada riwayat peminjaman
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
