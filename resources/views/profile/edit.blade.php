<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">
                    <i class="bi bi-person-circle" style="color: var(--accent-primary);"></i> Profil Saya
                </h2>
                <p class="mb-0" style="color: var(--text-muted);">Kelola informasi akun dan keamanan Anda</p>
            </div>
            <span class="badge px-3 py-2 fs-6" style="background: var(--accent-light); color: var(--accent-primary); border: 1px solid var(--accent-primary);">
                <i class="bi bi-shield-check"></i> {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </x-slot>

    {{-- Banner Info Akun --}}
    <div class="card border-0 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:72px; height:72px; background: rgba(255,255,255,0.2);">
                    <i class="bi bi-person-fill text-white" style="font-size: 2.5rem;"></i>
                </div>
                <div>
                    <h4 class="fw-bold text-white mb-1">{{ auth()->user()->name }}</h4>
                    <p class="mb-1 text-white opacity-75"><i class="bi bi-envelope"></i> {{ auth()->user()->email }}</p>
                    <small class="text-white opacity-60">
                        <i class="bi bi-calendar3"></i> Bergabung {{ auth()->user()->created_at->format('d M Y') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Kolom Kiri --}}
        <div class="col-lg-8">

            {{-- Card: Update Informasi Profil --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header d-flex align-items-center gap-2">
                    <div class="rounded p-2" style="background: var(--accent-light);">
                        <i class="bi bi-person-gear" style="color: var(--accent-primary);"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color: var(--text-primary);">Informasi Profil</h5>
                        <small style="color: var(--text-muted);">Perbarui nama dan alamat email akun Anda</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold" style="color: var(--text-secondary);">
                                <i class="bi bi-person"></i> Nama Lengkap
                            </label>
                            <input id="name" name="name" type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', auth()->user()->name) }}"
                                required autofocus autocomplete="name"
                                placeholder="Masukkan nama lengkap">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold" style="color: var(--text-secondary);">
                                <i class="bi bi-envelope"></i> Alamat Email
                            </label>
                            <input id="email" name="email" type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', auth()->user()->email) }}"
                                required autocomplete="username"
                                placeholder="Masukkan email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle"></i> Simpan Perubahan
                            </button>
                            @if(session('status') === 'profile-updated')
                                <span class="badge bg-success px-3 py-2">
                                    <i class="bi bi-check-circle-fill"></i> Tersimpan!
                                </span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Card: Ubah Password --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex align-items-center gap-2">
                    <div class="rounded p-2" style="background: rgba(59,130,246,0.15);">
                        <i class="bi bi-lock-fill" style="color: #3b82f6;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color: var(--text-primary);">Ubah Password</h5>
                        <small style="color: var(--text-muted);">Gunakan password panjang dan acak agar akun lebih aman</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold" style="color: var(--text-secondary);">
                                <i class="bi bi-lock"></i> Password Saat Ini
                            </label>
                            <input id="current_password" name="current_password" type="password"
                                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                autocomplete="current-password"
                                placeholder="••••••••">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold" style="color: var(--text-secondary);">
                                <i class="bi bi-lock-fill"></i> Password Baru
                            </label>
                            <input id="password" name="password" type="password"
                                class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                autocomplete="new-password"
                                placeholder="••••••••">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold" style="color: var(--text-secondary);">
                                <i class="bi bi-lock-fill"></i> Konfirmasi Password Baru
                            </label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                                autocomplete="new-password"
                                placeholder="••••••••">
                            @error('password_confirmation', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-shield-lock"></i> Perbarui Password
                            </button>
                            @if(session('status') === 'password-updated')
                                <span class="badge bg-success px-3 py-2">
                                    <i class="bi bi-check-circle-fill"></i> Password diperbarui!
                                </span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

        </div>

        {{-- Kolom Kanan --}}
        <div class="col-lg-4">

            {{-- Card: Info Akun --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">
                        <i class="bi bi-info-circle" style="color: var(--accent-primary);"></i> Info Akun
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);">
                                <i class="bi bi-person me-2"></i> Nama
                            </span>
                            <strong style="color: var(--text-primary);">{{ auth()->user()->name }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);">
                                <i class="bi bi-shield me-2"></i> Role
                            </span>
                            <span class="badge" style="background: var(--accent-primary);">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);">
                                <i class="bi bi-calendar me-2"></i> Bergabung
                            </span>
                            <small style="color: var(--text-secondary);">{{ auth()->user()->created_at->format('d M Y') }}</small>
                        </li>
                        @if(auth()->user()->anggota_id)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3"
                            style="background: transparent; border-color: var(--border-color);">
                            <span style="color: var(--text-muted);">
                                <i class="bi bi-person-badge me-2"></i> Status
                            </span>
                            <span class="badge bg-success">Anggota Aktif</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            {{-- Card: Hapus Akun --}}
            <div class="card border-0 shadow-sm" style="border-left: 3px solid var(--danger) !important;">
                <div class="card-header d-flex align-items-center gap-2">
                    <div class="rounded p-2" style="background: rgba(239,68,68,0.15);">
                        <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-danger">Zona Berbahaya</h6>
                        <small style="color: var(--text-muted);">Tindakan tidak dapat dibatalkan</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <p class="small mb-3" style="color: var(--text-muted);">
                        Setelah akun dihapus, semua data Anda akan hilang permanen. Pastikan Anda sudah menyimpan data penting sebelum melanjutkan.
                    </p>
                    <button type="button" class="btn btn-danger w-100"
                        data-bs-toggle="modal" data-bs-target="#modalHapusAkun">
                        <i class="bi bi-trash3"></i> Hapus Akun Saya
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Modal Konfirmasi Hapus Akun --}}
    <div class="modal fade" id="modalHapusAkun" tabindex="-1" aria-labelledby="modalHapusAkunLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom" style="border-color: var(--border-color) !important;">
                    <h5 class="modal-title text-danger fw-bold" id="modalHapusAkunLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus Akun
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <strong>Peringatan!</strong> Tindakan ini tidak dapat dibatalkan.
                    </div>
                    <p style="color: var(--text-secondary);">
                        Semua data akun Anda, termasuk riwayat peminjaman, akan dihapus secara permanen. Masukkan password untuk konfirmasi.
                    </p>
                    <form method="post" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('delete')
                        <div class="mb-3">
                            <label for="delete_password" class="form-label fw-semibold" style="color: var(--text-secondary);">
                                Password
                            </label>
                            <input id="delete_password" name="password" type="password"
                                class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                placeholder="Masukkan password Anda">
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash3"></i> Ya, Hapus Akun
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if($errors->userDeletion->isNotEmpty())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('modalHapusAkun'));
            modal.show();
        });
    </script>
    @endif

</x-app-layout>
