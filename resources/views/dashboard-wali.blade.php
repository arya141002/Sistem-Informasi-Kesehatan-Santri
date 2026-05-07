<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Wali Santri — SIPKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('styles')
    <style>
        body{font-family:'Poppins',sans-serif;background:#f6f8fb}
        .stat{background:linear-gradient(180deg,#fff,#fbfdff);border-radius:12px;padding:18px}
        .hero-banner{height:160px;border-radius:12px;background-image:url('https://source.unsplash.com/1200x400/?family,children');background-size:cover;background-position:center}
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
        @include('partials.sidebar-wali')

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
                        <div class="text-muted">Dashboard Wali Santri - Sistem Informasi Perizinan Kesehatan</div>
                    </div>
                    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
                        <div class="small text-muted">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card text-center">
                            <div class="label">Santri Anda</div>
                            <div class="value mt-2">{{ $santris->count() ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card text-center">
                            <div class="label">Izin Pending</div>
                            <div class="value mt-2 text-warning">{{ $permissionPending ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card text-center">
                            <div class="label">Izin Disetujui</div>
                            <div class="value mt-2 text-success">{{ $permissionApproved ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card text-center">
                            <div class="label">Izin Ditolak</div>
                            <div class="value mt-2 text-danger">{{ $permissionRejected ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                <!-- Santri List -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Daftar Santri Anda</h5>
                            </div>
                            <div class="card-body">
                                @if($santris->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>NIS</th>
                                                    <th>Nama</th>
                                                    <th>Kelas</th>
                                                    <th>Asrama</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($santris as $santri)
                                                    <tr>
                                                        <td>{{ $santri->nis }}</td>
                                                        <td>{{ $santri->nama }}</td>
                                                        <td>{{ $santri->kelas }}</td>
                                                        <td>{{ $santri->asrama ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="bi bi-person-x fs-1 text-muted"></i>
                                        <p class="mt-2 text-muted">Belum ada santri yang terdaftar untuk akun Anda</p>
                                        <small class="text-muted">Silakan hubungi admin untuk mendaftarkan santri Anda</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card info-card">
                            <div class="card-header">
                                <h6 class="mb-0">Informasi</h6>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Monitor status izin kesehatan santri</li>
                                    <li class="mb-2"><i class="bi bi-bell-fill text-primary me-2"></i>Dapatkan notifikasi status izin</li>
                                    <li class="mb-2"><i class="bi bi-file-earmark-text-fill text-info me-2"></i>Lihat riwayat kesehatan santri</li>
                                    <li class="mb-2"><i class="bi bi-headset text-warning me-2"></i>Hubungi admin untuk bantuan</li>
                                </ul>
                            </div>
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