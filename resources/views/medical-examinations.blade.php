<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemeriksaan Kesehatan Santri — SIPKS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('styles')
    <style>
        body{font-family:'Poppins',sans-serif;background:#f6f8fb}
        .stat{background:linear-gradient(180deg,#fff,#fbfdff);border-radius:12px;padding:18px}
        /* ensure main content spacing when sidebar is visible */
        @media (min-width:768px){ .content-wrap{margin-left:0px} }
        /* dashboard specific */
        .stat-card{min-width:250px;border-radius:14px;padding:28px 30px;background:#fff;box-shadow:0 8px 20px rgba(11,24,39,0.06);display:flex;flex-direction:column;justify-content:center;flex:1 1 0}
        .stat-card .label{color:#6b7280;font-size:0.95rem}
        .stat-card .value{font-size:48px;font-weight:600;color:#111827}
        .info-card{border-radius:10px}
        @media (max-width:991.98px){ .stat-card{min-width:220px} }
        .examination-card {background:white;border-radius:12px;padding:20px;margin-bottom:20px;}
        .form-section {border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px;}
        .form-section:last-child {border-bottom: none; padding-bottom: 0; margin-bottom: 0;}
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
                        <h2 class="mb-1">Pemeriksaan Kesehatan Santri</h2>
                        <div class="text-muted">Input hasil pemeriksaan kesehatan santri pondok pesantren</div>
                    </div>
                    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
                        <div class="small text-muted">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Jumlah Pemeriksaan</div>
                            <div class="value mt-3">{{ $examinations ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Santri Diperiksa</div>
                            <div class="value mt-3">{{ $examinedStudents ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Hari Ini</div>
                            <div class="value mt-3">5</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Perlu Rujukan</div>
                            <div class="value mt-3">2</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Form Pemeriksaan Medis</h4>
                            <div>
                                <button class="btn btn-outline-primary me-2">
                                    <i class="bi bi-search me-1"></i> Cari
                                </button>
                                <button class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Pemeriksaan
                                </button>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <form>
                                    <div class="form-section">
                                        <h5 class="mb-3">Data Santri</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="studentName" class="form-label">Nama Santri</label>
                                                    <select class="form-select" id="studentName">
                                                        <option selected>Pilih santri...</option>
                                                        <option>Ahmad Fauzi</option>
                                                        <option>Siti Nurhaliza</option>
                                                        <option>Budi Santoso</option>
                                                        <option>Indah Permata</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="examinationDate" class="form-label">Tanggal Pemeriksaan</label>
                                                    <input type="date" class="form-control" id="examinationDate" value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-section">
                                        <h5 class="mb-3">Pemeriksaan Fisik</h5>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label for="temperature" class="form-label">Suhu Tubuh (°C)</label>
                                                    <input type="number" class="form-control" id="temperature" placeholder="36.5" step="0.1">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label for="bloodPressure" class="form-label">Tekanan Darah</label>
                                                    <input type="text" class="form-control" id="bloodPressure" placeholder="120/80">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label for="heartRate" class="form-label">Denyut Jantung (/menit)</label>
                                                    <input type="number" class="form-control" id="heartRate" placeholder="72">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label for="weight" class="form-label">Berat Badan (kg)</label>
                                                    <input type="number" class="form-control" id="weight" placeholder="55" step="0.1">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label for="height" class="form-label">Tinggi Badan (cm)</label>
                                                    <input type="number" class="form-control" id="height" placeholder="160">
                                                </div>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="mb-3">
                                                    <label for="physicalExamNotes" class="form-label">Catatan Pemeriksaan Fisik</label>
                                                    <textarea class="form-control" id="physicalExamNotes" rows="2" placeholder="Deskripsi hasil pemeriksaan fisik..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-section">
                                        <h5 class="mb-3">Gejala & Diagnosa</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="symptoms" class="form-label">Gejala yang Dialami</label>
                                                    <textarea class="form-control" id="symptoms" rows="3" placeholder="Deskripsikan gejala yang dialami oleh santri..."></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="diagnosis" class="form-label">Diagnosa Sementara</label>
                                                    <textarea class="form-control" id="diagnosis" rows="3" placeholder="Deskripsikan diagnosa sementara berdasarkan pemeriksaan..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-section">
                                        <h5 class="mb-3">Penanganan & Status</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="treatment" class="form-label">Penanganan yang Diberikan</label>
                                                    <textarea class="form-control" id="treatment" rows="3" placeholder="Deskripsikan penanganan atau terapi yang diberikan..."></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="followUp" class="form-label">Tindak Lanjut</label>
                                                    <textarea class="form-control" id="followUp" rows="3" placeholder="Deskripsikan tindakan lanjutan jika diperlukan..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Status Kesehatan</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="healthStatus" id="statusHealthy" checked>
                                                        <label class="form-check-label" for="statusHealthy">
                                                            Sehat
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="healthStatus" id="statusSick">
                                                        <label class="form-check-label" for="statusSick">
                                                            Sakit Ringan
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="healthStatus" id="statusSerious">
                                                        <label class="form-check-label" for="statusSerious">
                                                            Sakit Serius (Perlu Rujukan)
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="doctorNotes" class="form-label">Catatan Dokter/Petugas Kesehatan</label>
                                                    <textarea class="form-control" id="doctorNotes" rows="2" placeholder="Catatan tambahan dari petugas kesehatan..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end">
                                        <button type="reset" class="btn btn-secondary me-2">Reset</button>
                                        <button type="submit" class="btn btn-primary">Simpan Pemeriksaan</button>
                                    </div>
                                </form>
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