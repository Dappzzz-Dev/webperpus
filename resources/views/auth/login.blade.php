<x-guest-layout>

    <div class="auth-form-header">
        <h2>Selamat Datang 👋</h2>
        <p>Masuk ke akun perpustakaan Anda</p>
    </div>

    @if(session('status'))
        <div class="alert-auth">
            <i class="bi bi-info-circle me-2"></i>{{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-auth" style="background:rgba(239,68,68,0.1);border-color:rgba(239,68,68,0.25);color:#f87171;">
            <i class="bi bi-exclamation-triangle me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">
                <i class="bi bi-envelope me-1"></i> Alamat Email
            </label>
            <input id="email" type="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0" for="password">
                    <i class="bi bi-lock me-1"></i> Password
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="••••••••"
                required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">Ingat saya di perangkat ini</label>
        </div>

        <button type="submit" class="btn-auth">
            <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
        </button>
    </form>

    <div class="auth-footer-link">
        Belum punya akun? <a href="{{ route('register') }}">Daftar Gratis</a>
    </div>

</x-guest-layout>
