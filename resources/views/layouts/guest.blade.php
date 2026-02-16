<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Perpustakaan Digital') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *,*::before,*::after{box-sizing:border-box}
        :root{
            --bg-primary:#0f172a;--bg-secondary:#1e293b;--bg-tertiary:#334155;--bg-card:#1e293b;
            --text-primary:#f1f5f9;--text-secondary:#cbd5e1;--text-muted:#94a3b8;
            --accent-primary:#14b8a6;--accent-secondary:#0d9488;--accent-light:rgba(20,184,166,0.1);
            --border-color:#334155;--danger:#ef4444;
        }
        html,body{height:100%;font-family:'Inter',-apple-system,BlinkMacSystemFont,sans-serif;background:var(--bg-primary);color:var(--text-primary);margin:0;padding:0;}
        .auth-wrapper{min-height:100vh;display:flex;}
        /* Hero */
        .auth-hero{flex:0 0 42%;background:linear-gradient(160deg,#0f172a 0%,#1e293b 50%,#0d9488 100%);display:flex;flex-direction:column;justify-content:center;align-items:flex-start;padding:60px 48px;position:relative;overflow:hidden;}
        .auth-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 30% 20%,rgba(20,184,166,0.18) 0%,transparent 55%),radial-gradient(ellipse at 80% 80%,rgba(13,148,136,0.12) 0%,transparent 50%);pointer-events:none;}
        .auth-hero>*{position:relative;z-index:1;}
        .hero-brand{display:flex;align-items:center;gap:12px;margin-bottom:56px;}
        .hero-brand-icon{width:42px;height:42px;background:linear-gradient(135deg,var(--accent-secondary),var(--accent-primary));border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;}
        .hero-brand-text{font-size:1.1rem;font-weight:700;color:#fff;letter-spacing:-0.3px;}
        .hero-title{font-size:2.2rem;font-weight:700;line-height:1.25;color:#fff;margin-bottom:14px;letter-spacing:-0.5px;}
        .hero-title span{color:var(--accent-primary);}
        .hero-desc{font-size:0.9rem;color:rgba(203,213,225,0.75);line-height:1.75;margin-bottom:36px;max-width:340px;}
        .hero-features{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:12px;}
        .hero-features li{display:flex;align-items:center;gap:10px;font-size:0.85rem;color:rgba(203,213,225,0.8);}
        .feat-icon{width:28px;height:28px;background:var(--accent-light);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--accent-primary);font-size:0.8rem;flex-shrink:0;}
        .hero-deco{position:absolute;bottom:30px;right:30px;opacity:0.05;font-size:9rem;color:var(--accent-primary);line-height:1;}
        /* Form panel */
        .auth-form-panel{flex:1;background:var(--bg-primary);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:40px 32px;overflow-y:auto;}
        .auth-form-inner{width:100%;max-width:420px;}
        .auth-form-header{margin-bottom:28px;}
        .auth-form-header h2{font-size:1.6rem;font-weight:700;color:var(--text-primary);letter-spacing:-0.4px;margin-bottom:6px;}
        .auth-form-header p{font-size:0.875rem;color:var(--text-muted);margin:0;}
        /* Form elements */
        .form-group{margin-bottom:16px;}
        .form-label{font-size:0.78rem;font-weight:600;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;display:block;}
        .form-control,.form-select,textarea.form-control{background:var(--bg-secondary)!important;border:1px solid var(--border-color)!important;color:var(--text-primary)!important;border-radius:10px;padding:10px 14px;font-size:0.9rem;transition:border-color 0.2s,box-shadow 0.2s;width:100%;}
        .form-control:focus,.form-select:focus,textarea.form-control:focus{background:var(--bg-secondary)!important;border-color:var(--accent-primary)!important;color:var(--text-primary)!important;box-shadow:0 0 0 3px rgba(20,184,166,0.15)!important;outline:none;}
        .form-control::placeholder,textarea.form-control::placeholder{color:var(--text-muted)!important;font-size:0.875rem;}
        .form-control.is-invalid{border-color:var(--danger)!important;}
        .invalid-feedback{color:#f87171;font-size:0.78rem;margin-top:4px;}
        .input-hint{font-size:0.775rem;color:var(--text-muted);margin-top:4px;}
        .form-check-input{background-color:var(--bg-tertiary)!important;border-color:var(--border-color)!important;border-radius:4px!important;}
        .form-check-input:checked{background-color:var(--accent-primary)!important;border-color:var(--accent-primary)!important;}
        .form-check-label{color:var(--text-secondary);font-size:0.875rem;}
        /* Buttons */
        .btn-auth{width:100%;padding:12px;border-radius:10px;font-size:0.9rem;font-weight:600;border:none;background:linear-gradient(135deg,var(--accent-secondary),var(--accent-primary));color:#fff;transition:all 0.2s ease;box-shadow:0 0 20px rgba(20,184,166,0.2);cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;}
        .btn-auth:hover{transform:translateY(-1px);box-shadow:0 6px 24px rgba(20,184,166,0.35);filter:brightness(1.05);color:#fff;}
        /* Auth links */
        .auth-footer-link{text-align:center;margin-top:22px;font-size:0.875rem;color:var(--text-muted);}
        .auth-footer-link a{color:var(--accent-primary);font-weight:600;text-decoration:none;}
        .auth-footer-link a:hover{color:var(--accent-secondary);text-decoration:underline;}
        .forgot-link{font-size:0.8rem;color:var(--text-muted);text-decoration:none;transition:color 0.2s;}
        .forgot-link:hover{color:var(--accent-primary);}
        /* Info box */
        .auth-info-box{background:rgba(20,184,166,0.07);border:1px solid rgba(20,184,166,0.2);border-radius:10px;padding:13px 15px;margin-bottom:18px;}
        .auth-info-box p{font-size:0.8rem;color:rgba(203,213,225,0.85);margin:0;line-height:1.7;}
        /* Alert */
        .alert-auth{background:rgba(20,184,166,0.1);border:1px solid rgba(20,184,166,0.25);border-radius:10px;color:var(--accent-primary);padding:11px 15px;font-size:0.85rem;margin-bottom:18px;}
        /* Divider */
        .auth-divider{display:flex;align-items:center;gap:10px;margin:18px 0;color:var(--text-muted);font-size:0.78rem;}
        .auth-divider::before,.auth-divider::after{content:'';flex:1;height:1px;background:var(--border-color);}
        /* Mobile */
        @media(max-width:768px){
            .auth-wrapper{flex-direction:column;}
            .auth-hero{flex:none;padding:24px 20px 20px;}
            .hero-title{font-size:1.4rem;margin-bottom:8px;}
            .hero-desc,.hero-features,.hero-deco{display:none;}
            .hero-brand{margin-bottom:0;}
            .auth-form-panel{padding:28px 20px 40px;}
            .auth-form-inner{max-width:100%;}
        }
        @media(max-width:480px){
            .auth-hero{padding:18px 16px 16px;}
            .auth-form-panel{padding:22px 14px 36px;}
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    {{-- Hero Panel --}}
    <div class="auth-hero">
        <div class="hero-brand">
            <div class="hero-brand-icon"><i class="bi bi-book-fill text-white"></i></div>
            <span class="hero-brand-text">Perpustakaan <span style="color:var(--accent-primary)">Digital</span></span>
        </div>
        <h1 class="hero-title">Baca, Pinjam,<br><span>Berkembang.</span></h1>
        <p class="hero-desc">Platform perpustakaan digital sekolah — mudah, cepat, dan gratis. Kelola peminjaman buku langsung dari mana saja.</p>
        <ul class="hero-features">
            <li><span class="feat-icon"><i class="bi bi-lightning-fill"></i></span>Peminjaman instan tanpa antri</li>
            <li><span class="feat-icon"><i class="bi bi-book-half"></i></span>Akses ratusan koleksi buku</li>
            <li><span class="feat-icon"><i class="bi bi-bell-fill"></i></span>Notifikasi batas kembali otomatis</li>
            <li><span class="feat-icon"><i class="bi bi-shield-check-fill"></i></span>Data aman dan terlindungi</li>
        </ul>
        <div class="hero-deco"><i class="bi bi-book-fill"></i></div>
    </div>
    {{-- Form Panel --}}
    <div class="auth-form-panel">
        <div class="auth-form-inner">
            {{ $slot }}
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
