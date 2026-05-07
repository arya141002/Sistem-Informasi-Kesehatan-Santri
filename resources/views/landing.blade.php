<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Perizinan Kesehatan Santri — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg,#eef2ff 0%,#e6fffa 100%); }
        .hero-card { border-radius: 18px; box-shadow: 0 10px 30px rgba(11,24,39,0.08); overflow: hidden; }
        .brand { font-weight:700; letter-spacing:0.2px; }
        .illustration { background: linear-gradient(180deg,#fff 0%,#f8fafc 100%); }
        .btn-primary { background: linear-gradient(90deg,#2563eb,#4f46e5); border: none; }
    </style>
</head>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Perizinan Kesehatan Santri — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--accent:#4f46e5;--muted:#6b7280}
        body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial; background:radial-gradient(circle at 10% 20%, rgba(79,70,229,0.06), transparent 15%), linear-gradient(135deg,#f8fafc 0%, #eef2ff 100%);}
        .card-hero{border-radius:20px; overflow:hidden; box-shadow:0 12px 30px rgba(11,24,39,0.08)}
        .hero-left{padding:48px}
        .hero-right{position:relative; min-height:340px}
        .glass{backdrop-filter: blur(6px); background: linear-gradient(135deg, rgba(255,255,255,0.7), rgba(255,255,255,0.5)); border-radius:12px}
        .logo-pill{display:inline-flex;align-items:center;gap:.6rem;padding:.45rem .8rem;border-radius:999px;background:linear-gradient(90deg,rgba(79,70,229,0.12),rgba(59,130,246,0.08))}
        .float-badge{position:absolute;right:18px;top:18px;background:linear-gradient(90deg,var(--accent),#2563eb);color:#fff;padding:8px 12px;border-radius:12px;font-weight:600;box-shadow:0 8px 24px rgba(79,70,229,0.14)}
        .btn-cta{background:linear-gradient(90deg,var(--accent),#2563eb);border:none}
        .fade-up{transform:translateY(18px);opacity:0;animation:up .7s forwards ease-out}
        @keyframes up{to{transform:none;opacity:1}}
        .feature{display:flex;align-items:flex-start;gap:.6rem}
        .feature .bi{font-size:1.25rem;color:var(--accent)}
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="row g-0 card-hero align-items-stretch">
                    <div class="col-md-6 hero-left">
                        <div class="mb-3">
                            <span class="logo-pill"><i class="bi bi-shield-check"></i><strong>SIPKS</strong></span>
                        </div>
                        <h1 class="display-6 mb-3">Perizinan Kesehatan Santri — Cepat & Terpercaya</h1>
                        <p class="text-muted mb-4">Sistem untuk mengelola izin keluar, kunjungan kesehatan, dan catatan medis santri. Ringkas, aman, dan mudah diakses oleh admin serta wali santri.</p>

                        <div class="mb-4 d-grid gap-3">
                            <div class="feature fade-up" style="animation-delay:.05s"><i class="bi bi-check-circle-fill"></i><div><strong>Riwayat Terpusat</strong><div class="text-muted small">Semua catatan kesehatan tersimpan rapi</div></div></div>
                            <div class="feature fade-up" style="animation-delay:.12s"><i class="bi bi-bell-fill"></i><div><strong>Notifikasi Real-time</strong><div class="text-muted small">Info izin langsung ke wali</div></div></div>
                        </div>
                    </div>

                    <div class="col-md-6 hero-right position-relative d-flex align-items-center justify-content-center">
                        <div class="float-badge">Untuk Pesantren</div>
                        <img src="https://source.unsplash.com/900x700/?school,students,health" alt="hero" style="width:100%;height:100%;object-fit:cover;filter:saturate(0.95)">

                        <div class="position-absolute bottom-0 start-0 p-4" style="width:100%">
                            <div id="login" class="mx-auto" style="max-width:380px">
                                <div class="glass p-4 shadow-sm">
                                    <h5 class="mb-2">Masuk ke akun</h5>
                                    @if($errors->any())
                                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                                    @endif
                                    <form method="POST" action="/login">
                                        @csrf
                                        <div class="mb-2">
                                            <input type="email" name="email" value="{{ old('email') }}" required class="form-control form-control-lg" placeholder="Email">
                                        </div>
                                        <div class="mb-2">
                                            <input type="password" name="password" required class="form-control form-control-lg" placeholder="Password">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-3 small text-muted">
                                            <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
                                            <a href="#">Lupa password?</a>
                                        </div>
                                        <div class="d-grid">
                                            <button class="btn btn-cta btn-lg">Masuk</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="text-center mt-2 small text-muted">Tidak punya akun? Hubungi admin pesantren.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-4 small text-muted">Didesain modern dengan fokus pada kemudahan operasional.</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // stagger entrance
        document.querySelectorAll('.fade-up').forEach((el,i)=>el.style.animationDelay = (i*120)+'ms');
    </script>
</body>
</html>
