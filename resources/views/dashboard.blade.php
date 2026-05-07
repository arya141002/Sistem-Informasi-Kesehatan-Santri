<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — SIPKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('styles')
    <style>
        body{font-family:'Poppins',sans-serif;background:#f6f8fb}
        .stat{background:linear-gradient(180deg,#fff,#fbfdff);border-radius:12px;padding:18px}
        .hero-banner{height:160px;border-radius:12px;background-image:url('https://source.unsplash.com/1200x400/?clinic,school,nurse');background-size:cover;background-position:center}
        /* ensure main content spacing when sidebar is visible */
        @media (min-width:768px){ .content-wrap{margin-left:0px} }
        /* dashboard specific */
        .stat-card{min-width:250px;border-radius:14px;padding:28px 30px;background:#fff;box-shadow:0 8px 20px rgba(11,24,39,0.06);display:flex;flex-direction:column;justify-content:center;flex:1 1 0}
        .stat-card .label{color:#6b7280;font-size:0.95rem}
        .stat-card .value{font-size:48px;font-weight:600;color:#111827}
        .info-card{border-radius:10px}
        @media (max-width:991.98px){ .stat-card{min-width:220px} }
    </style>
</head>
<body>
    <div class="d-flex">
        @include('partials.sidebar')

        <main class="flex-fill p-4 content-wrap">
            <!-- Mobile top bar with sidebar toggle -->
            <div class="d-md-none mb-3 d-flex justify-content-between align-items-center">
                <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
                    <i class="bi bi-list"></i> Menu
                </button>
                <div class="small text-muted">{{ now()->format('d M Y') }}</div>
            </div>

            <div class="container-fluid px-0">
                <div class="row mb-4 align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-1">Halo, {{ auth()->user()->name ?? auth()->user()->email }}</h2>
                        <div class="text-muted">Sistem Informasi Perizinan Kesehatan Santri</div>
                    </div>
                    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
                        <div class="small text-muted">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex">
                            <div class="d-flex gap-4 flex-wrap justify-content-between w-100">
                                <div class="stat-card text-start me-2">
                                    <div class="label">Permintaan Izin Baru</div>
                                    <div class="value mt-3">{{ $permissionPending ?? 0 }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 d-flex">
                        <div class="card info-card p-3 ms-lg-4 align-self-start" style="width:100%; max-width:360px">
                            <h6 class="mb-2">Informasi Cepat</h6>
                            <ul class="list-unstyled small mb-0">
                                <li>• Hubungi petugas kesehatan untuk kasus darurat</li>
                                <li>• Perbarui data santri secara berkala</li>
                                <li>• Total Santri: <strong>{{ $santriCount ?? 0 }}</strong></li>
                                <li>• Total Izin: <strong>{{ $permissionTotal ?? 0 }}</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
