<x-guest-layout>

    <div class="auth-form-header">
        <h2>Buat Akun Baru</h2>
        <p>Daftar untuk mulai meminjam buku</p>
    </div>

    @if($errors->any())
        <div class="alert-auth" style="background:rgba(239,68,68,0.1);border-color:rgba(239,68,68,0.25);color:#f87171;">
            <i class="bi bi-exclamation-triangle me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama --}}
        <div class="form-group">
            <label class="form-label" for="name">
                <i class="bi bi-person me-1"></i> Nama Lengkap
            </label>
            <input id="name" type="text" name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required autofocus autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label class="form-label" for="email">
                <i class="bi bi-envelope me-1"></i> Alamat Email
            </label>
            <input id="email" type="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="input-hint">Gunakan email yang valid dan aktif</div>
        </div>

        {{-- NIS + Kelas (2 kolom di desktop) --}}
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="form-group mb-0">
                    <label class="form-label" for="no_induk">
                        <i class="bi bi-id-card me-1"></i> NIS
                    </label>
                    <input id="no_induk" type="text" name="no_induk"
                        class="form-control @error('no_induk') is-invalid @enderror"
                        value="{{ old('no_induk') }}"
                        placeholder="Nomor Induk Siswa"
                        required>
                    @error('no_induk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group mb-0">
                    <label class="form-label" for="kelas">
                        <i class="bi bi-mortarboard me-1"></i> Kelas
                    </label>
                    <input id="kelas" type="text" name="kelas"
                        class="form-control @error('kelas') is-invalid @enderror"
                        value="{{ old('kelas') }}"
                        placeholder="X IPA 1"
                        required>
                    @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Telepon --}}
        <div class="form-group mt-3">
            <label class="form-label" for="telepon">
                <i class="bi bi-phone me-1"></i> No. Telepon
                <span style="color:var(--text-muted);font-weight:400;text-transform:none;letter-spacing:0;">(opsional)</span>
            </label>
            <input id="telepon" type="text" name="telepon"
                class="form-control @error('telepon') is-invalid @enderror"
                value="{{ old('telepon') }}"
                placeholder="08xxxxxxxxxx">
            @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Password + Konfirmasi (2 kolom di desktop) --}}
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="form-group mb-0">
                    <label class="form-label" for="password">
                        <i class="bi bi-lock me-1"></i> Password
                    </label>
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Min. 8 karakter"
                        required autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group mb-0">
                    <label class="form-label" for="password_confirmation">
                        <i class="bi bi-lock-fill me-1"></i> Konfirmasi
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        placeholder="Ulangi password"
                        required autocomplete="new-password">
                    @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Info Box --}}
        <div class="auth-info-box mt-4">
            <p>
                <i class="bi bi-info-circle-fill me-1" style="color:var(--accent-primary);"></i>
                <strong style="color:var(--accent-primary);">Informasi Peminjaman</strong><br>
                Maks. <strong>3 buku</strong> bersamaan &nbsp;·&nbsp;
                Durasi <strong>1–14 hari</strong> &nbsp;·&nbsp;
                Denda <strong>Rp1.000/hari</strong>
            </p>
        </div>

        <button type="submit" class="btn-auth mt-1">
            <i class="bi bi-person-plus-fill"></i> Daftar Sekarang
        </button>
    </form>

    <div class="auth-footer-link">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>

</x-guest-layout>
