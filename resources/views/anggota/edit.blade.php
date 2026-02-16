<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold mb-0" style="color: var(--text-primary);">Edit Data Anggota</h2>
            <a href="{{ route('anggota.show', $anggotum) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </x-slot>

    <form action="{{ route('anggota.update', $anggotum) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- Kolom Kiri --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header d-flex align-items-center gap-2">
                        <div class="rounded p-2" style="background: var(--accent-light);">
                            <i class="bi bi-person-vcard" style="color: var(--accent-primary);"></i>
                        </div>
                        <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">Data Identitas</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    value="{{ old('nama', $anggotum->nama) }}" required>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                    NIS <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="no_induk"
                                    class="form-control @error('no_induk') is-invalid @enderror"
                                    value="{{ old('no_induk', $anggotum->no_induk) }}" required>
                                @error('no_induk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                    Kelas <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="kelas"
                                    class="form-control @error('kelas') is-invalid @enderror"
                                    value="{{ old('kelas', $anggotum->kelas) }}" required>
                                @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">Telepon</label>
                                <input type="text" name="telepon"
                                    class="form-control @error('telepon') is-invalid @enderror"
                                    value="{{ old('telepon', $anggotum->telepon) }}" placeholder="08xxxxxxxxxx">
                                @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">Alamat</label>
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                    rows="2">{{ old('alamat', $anggotum->alamat) }}</textarea>
                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section Akun Login --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header d-flex align-items-center gap-2">
                        <div class="rounded p-2" style="background: rgba(59,130,246,0.12);">
                            <i class="bi bi-person-lock" style="color: #3b82f6;"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">Akun Login</h6>
                            <small style="color: var(--text-muted);">
                                @if($anggotum->user)
                                    Anggota sudah memiliki akun — ubah email atau reset password di sini
                                @else
                                    Anggota belum memiliki akun — isi email & password untuk membuat
                                @endif
                            </small>
                        </div>
                    </div>
                    <div class="card-body p-4">

                        @if($anggotum->user)
                            {{-- Sudah punya akun --}}
                            <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded"
                                style="background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.2);">
                                <i class="bi bi-check-circle-fill text-success fs-4"></i>
                                <div>
                                    <p class="mb-0 fw-semibold" style="color: var(--text-primary);">Akun aktif</p>
                                    <small style="color: var(--text-muted);">Login sebagai: <strong>{{ $anggotum->user->email }}</strong></small>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                        <i class="bi bi-envelope me-1"></i> Email Login
                                    </label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $anggotum->user->email) }}"
                                        placeholder="email@contoh.com">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-12">
                                    <hr style="border-color: var(--border-color);">
                                    <p class="fw-semibold mb-3" style="color: var(--text-secondary);">
                                        <i class="bi bi-lock-fill me-1"></i> Reset Password
                                        <small class="fw-normal ms-1" style="color: var(--text-muted);">(kosongkan jika tidak ingin diubah)</small>
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="passwordInput"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Minimal 8 karakter (kosongkan jika tidak diubah)">
                                        <button type="button" class="btn btn-outline-secondary" id="togglePass" tabindex="-1">
                                            <i class="bi bi-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control" placeholder="Ulangi password baru">
                                </div>
                            </div>

                        @else
                            {{-- Belum punya akun --}}
                            <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded"
                                style="background: rgba(148,163,184,0.08); border: 1px solid rgba(148,163,184,0.15);">
                                <i class="bi bi-person-x fs-4" style="color: var(--text-muted);"></i>
                                <div>
                                    <p class="mb-0 fw-semibold" style="color: var(--text-secondary);">Belum ada akun</p>
                                    <small style="color: var(--text-muted);">Isi email dan password di bawah untuk membuat akun login baru.</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                        <i class="bi bi-envelope me-1"></i> Email Login
                                    </label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $anggotum->email) }}"
                                        placeholder="email@contoh.com">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                        <i class="bi bi-lock me-1"></i> Password
                                    </label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="passwordInput"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Minimal 8 karakter">
                                        <button type="button" class="btn btn-outline-secondary" id="togglePass" tabindex="-1">
                                            <i class="bi bi-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control" placeholder="Ulangi password">
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>

            {{-- Kolom Kanan --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header">
                        <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">
                            <i class="bi bi-person me-1" style="color: var(--accent-primary);"></i> {{ $anggotum->nama }}
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between py-3"
                                style="background: transparent; border-color: var(--border-color);">
                                <span style="color: var(--text-muted);">NIS</span>
                                <strong style="color: var(--text-primary);">{{ $anggotum->no_induk }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between py-3"
                                style="background: transparent; border-color: var(--border-color);">
                                <span style="color: var(--text-muted);">Kelas</span>
                                <strong style="color: var(--text-primary);">{{ $anggotum->kelas }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between py-3"
                                style="background: transparent; border-color: var(--border-color);">
                                <span style="color: var(--text-muted);">Status Akun</span>
                                @if($anggotum->user)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge" style="background: var(--bg-tertiary); color: var(--text-muted);">Tidak Ada</span>
                                @endif
                            </li>
                            <li class="list-group-item d-flex justify-content-between py-3"
                                style="background: transparent; border-color: var(--border-color);">
                                <span style="color: var(--text-muted);">Aktif Pinjam</span>
                                <strong style="color: var(--text-primary);">{{ $anggotum->sedangMeminjam() }}</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('anggota.show', $anggotum) }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>

    @push('scripts')
    <script>
        const togglePass = document.getElementById('togglePass');
        const eyeIcon = document.getElementById('eyeIcon');
        const passwordInput = document.getElementById('passwordInput');

        if (togglePass) {
            togglePass.addEventListener('click', function () {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
