<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold mb-0" style="color: var(--text-primary);">Tambah Anggota Baru</h2>
            <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </x-slot>

    <form action="{{ route('anggota.store') }}" method="POST" id="formAnggota">
        @csrf

        <div class="row g-4">

            {{-- ── Kolom Kiri: Data Anggota ── --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header d-flex align-items-center gap-2">
                        <div class="rounded p-2" style="background: var(--accent-light);">
                            <i class="bi bi-person-vcard" style="color: var(--accent-primary);"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">Data Identitas</h6>
                            <small style="color: var(--text-muted);">Informasi wajib anggota perpustakaan</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    value="{{ old('nama') }}" placeholder="Nama lengkap siswa" required>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                    NIS <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="no_induk"
                                    class="form-control @error('no_induk') is-invalid @enderror"
                                    value="{{ old('no_induk') }}" placeholder="Nomor induk" required>
                                @error('no_induk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                    Kelas <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="kelas"
                                    class="form-control @error('kelas') is-invalid @enderror"
                                    value="{{ old('kelas') }}" placeholder="X IPA 1" required>
                                @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">Telepon</label>
                                <input type="text" name="telepon"
                                    class="form-control @error('telepon') is-invalid @enderror"
                                    value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx">
                                @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                {{-- placeholder untuk alignment --}}
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold" style="color: var(--text-secondary);">Alamat</label>
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                    rows="2" placeholder="Alamat lengkap (opsional)">{{ old('alamat') }}</textarea>
                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── Section Akun Login ── --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded p-2" style="background: rgba(59,130,246,0.12);">
                                <i class="bi bi-person-lock" style="color: #3b82f6;"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">Akun Login</h6>
                                <small style="color: var(--text-muted);">Opsional — isi jika ingin buatkan akun untuk anggota ini</small>
                            </div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="toggleAkun" role="switch">
                            <label class="form-check-label fw-semibold" for="toggleAkun" style="color: var(--text-secondary);">
                                Buat Akun
                            </label>
                        </div>
                    </div>

                    <div id="sectionAkun" style="display: none;">
                        <div class="card-body p-4">
                            <div class="alert mb-4 d-flex align-items-start gap-2 py-3"
                                style="background: rgba(59,130,246,0.08); border: 1px solid rgba(59,130,246,0.2); border-radius: 10px;">
                                <i class="bi bi-info-circle-fill mt-1" style="color: #3b82f6; flex-shrink:0;"></i>
                                <div style="color: var(--text-secondary); font-size: 0.85rem;">
                                    Anggota akan dapat login menggunakan <strong>email</strong> dan <strong>password</strong> yang Anda tentukan di bawah ini.
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                        <i class="bi bi-envelope me-1"></i> Email Login <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" id="emailInput"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="email@contoh.com">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <small style="color: var(--text-muted);">Digunakan untuk masuk ke sistem</small>
                                </div>

                                <div class="col-md-6">
                                    {{-- spacer --}}
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                        <i class="bi bi-lock me-1"></i> Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="passwordInput"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Minimal 8 karakter">
                                        <button type="button" class="btn btn-outline-secondary" id="togglePass" tabindex="-1">
                                            <i class="bi bi-eye" id="eyeIcon"></i>
                                        </button>
                                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" style="color: var(--text-secondary);">
                                        <i class="bi bi-lock-fill me-1"></i> Konfirmasi Password <span class="text-danger">*</span>
                                    </label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control"
                                        placeholder="Ulangi password">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- State saat toggle OFF --}}
                    <div id="sectionNoAkun" class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 py-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width:40px;height:40px;background:var(--bg-tertiary);">
                                <i class="bi bi-person-x" style="color: var(--text-muted);"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold" style="color: var(--text-secondary);">Tanpa akun login</p>
                                <small style="color: var(--text-muted);">Anggota hanya terdaftar sebagai data perpustakaan. Aktifkan toggle di atas untuk membuat akun.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Kolom Kanan: Ringkasan & Aksi ── --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header">
                        <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">
                            <i class="bi bi-info-circle" style="color: var(--accent-primary);"></i> Panduan
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-color);">
                            <div class="d-flex gap-2 mb-1">
                                <span class="badge bg-success">Dengan Akun</span>
                            </div>
                            <small style="color: var(--text-muted);">Anggota bisa login mandiri dan meminjam buku sendiri melalui sistem.</small>
                        </div>
                        <div>
                            <div class="d-flex gap-2 mb-1">
                                <span class="badge" style="background: var(--bg-tertiary); color: var(--text-secondary);">Tanpa Akun</span>
                            </div>
                            <small style="color: var(--text-muted);">Anggota hanya tercatat sebagai data. Peminjaman dilakukan oleh admin.</small>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div id="summaryAkun" class="mb-3 pb-3" style="border-bottom: 1px solid var(--border-color); display: none;">
                            <small class="text-uppercase fw-bold" style="color: var(--text-muted); letter-spacing: 0.5px;">Akun Login</small>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span style="color: var(--text-secondary); font-size: 0.875rem;">Akun akan dibuat</span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-save"></i> Simpan Anggota
                        </button>
                        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>

    @push('scripts')
    <script>
        const toggle = document.getElementById('toggleAkun');
        const sectionAkun = document.getElementById('sectionAkun');
        const sectionNoAkun = document.getElementById('sectionNoAkun');
        const summaryAkun = document.getElementById('summaryAkun');
        const emailInput = document.getElementById('emailInput');
        const passwordInput = document.getElementById('passwordInput');

        toggle.addEventListener('change', function () {
            if (this.checked) {
                sectionAkun.style.display = 'block';
                sectionNoAkun.style.display = 'none';
                summaryAkun.style.display = 'block';
                emailInput.required = true;
                passwordInput.required = true;
            } else {
                sectionAkun.style.display = 'none';
                sectionNoAkun.style.display = 'block';
                summaryAkun.style.display = 'none';
                emailInput.required = false;
                passwordInput.required = false;
                emailInput.value = '';
                passwordInput.value = '';
            }
        });

        // Toggle show/hide password
        document.getElementById('togglePass').addEventListener('click', function () {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });

        // Jika ada error validasi pada email/password, buka section akun otomatis
        @if($errors->has('email') || $errors->has('password'))
            toggle.checked = true;
            toggle.dispatchEvent(new Event('change'));
        @endif
    </script>
    @endpush
</x-app-layout>
