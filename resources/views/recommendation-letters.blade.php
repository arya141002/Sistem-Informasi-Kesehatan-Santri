<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Keterangan Kesehatan — SIPKS</title>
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
        .letter-card {background:white;border-radius:12px;padding:20px;margin-bottom:20px;}
        .signature-area {border-top: 1px dashed #ccc; min-height: 80px; display: flex; align-items: center; justify-content: center; color: #999; font-style: italic;}
        .letter-preview {background: white; border: 1px solid #ddd; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); min-height: 500px;}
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
                        <h2 class="mb-1">Surat Keterangan Kesehatan</h2>
                        <div class="text-muted">Buat surat rekomendasi pemeriksaan di faskes dan surat izin tidak masuk sekolah karena sakit</div>
                    </div>
                    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
                        <div class="small text-muted">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Jumlah Surat</div>
                            <div class="value mt-3">{{ $letters ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Surat Tahun Ini</div>
                            <div class="value mt-3">8</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Menunggu Persetujuan</div>
                            <div class="value mt-3">2</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Siap Dicetak</div>
                            <div class="value mt-3">6</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Buat Surat Keterangan Kesehatan Baru</h4>
                            <div>
                                <button class="btn btn-outline-primary me-2">
                                    <i class="bi bi-search me-1"></i> Cari
                                </button>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLetterModal">
                                    <i class="bi bi-plus-circle me-1"></i> Buat Surat
                                </button>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <form>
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
                                                        <label for="letterType" class="form-label">Jenis Surat</label>
                                                        <select class="form-select" id="letterType">
                                                            <option selected>Surat Rekomendasi Pemeriksaan di Faskes</option>
                                                            <option>Surat Izin Tidak Masuk Sekolah karena Sakit</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="startDate" class="form-label">Tanggal Awal</label>
                                                        <input type="date" class="form-control" id="startDate">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="endDate" class="form-label">Tanggal Akhir</label>
                                                        <input type="date" class="form-control" id="endDate">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="additionalNotes" class="form-label">Catatan Tambahan (Opsional)</label>
                                                <textarea class="form-control" id="additionalNotes" rows="3" placeholder="Catatan tambahan jika diperlukan..."></textarea>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-4">
                                        <h5>Pratinjau Surat</h5>
                                        <div class="letter-preview mt-3">
                                            <div class="text-center mb-4">
                                                <h5 class="mb-1">SURAT KETERANGANAN KESEHATAN</h5>
                                                <p class="text-muted mb-1">Nomor: SK/{{ date('Y/m/d') }}/001</p>
                                                <hr>
                                            </div>
                                            
                                            <p>Kepada Yth.<br>
                                            Bapak/Ibu Orang Tua/Wali Murid<br>
                                            Di Tempat</p>
                                            
                                            <p>Dengan Hormat,</p>
                                            
                                            <p>Bersama surat ini kami sampaikan bahwa santri atas nama <strong>[NAMA SANTRI]</strong>, NIS <strong>[NIS]</strong>, kelas <strong>[KELAS]</strong>, saat ini dalam kondisi kesehatan yang memerlukan istirahat/tindakan medis.</p>
                                            
                                            <p>Berdasarkan hasil pemeriksaan petugas kesehatan kami pada tanggal {{ date('d M Y') }}, yang bersangkutan dinyatakan [perlu berobat ke fasilitas kesehatan/perlu istirahat karena sakit] selama [lama waktu] terhitung mulai tanggal [tanggal awal] hingga [tanggal akhir].</p>
                                            
                                            <p>Demikian surat keterangan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>
                                            
                                            <div class="mt-5 pt-4">
                                                <div class="text-end">
                                                    <p class="mb-4">Jakarta, {{ date('d M Y') }}</p>
                                                    <div class="signature-area">
                                                        (Tanda Tangan dan Nama)
                                                    </div>
                                                    <p class="mb-0"><strong>[NAMA PETUGAS KESEHATAN]</strong></p>
                                                    <p class="mb-0 text-muted">Pengurus Pondok Pesantren</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h4 class="mb-3">Daftar Surat Keterangan Kesehatan</h4>
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nomor Surat</th>
                                                <th>Nama Santri</th>
                                                <th>Jenis Surat</th>
                                                <th>Tanggal</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>SK/2026/01/001</td>
                                                <td>Ahmad Fauzi</td>
                                                <td>Rekomendasi Pemeriksaan di Faskes</td>
                                                <td>15 Jan 2026</td>
                                                <td><span class="badge bg-success">Disetujui</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i></button>
                                                    <button class="btn btn-sm btn-outline-success me-1"><i class="bi bi-printer"></i></button>
                                                    <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>SK/2026/01/002</td>
                                                <td>Siti Nurhaliza</td>
                                                <td>Izin Tidak Masuk Sekolah karena Sakit</td>
                                                <td>14 Jan 2026</td>
                                                <td><span class="badge bg-warning">Menunggu</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i></button>
                                                    <button class="btn btn-sm btn-outline-success me-1"><i class="bi bi-printer"></i></button>
                                                    <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Create Letter -->
    <div class="modal fade" id="createLetterModal" tabindex="-1" aria-labelledby="createLetterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createLetterModalLabel">Buat Surat Keterangan Kesehatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modalStudentName" class="form-label">Nama Santri</label>
                                    <select class="form-select" id="modalStudentName">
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
                                    <label for="modalLetterType" class="form-label">Jenis Surat</label>
                                    <select class="form-select" id="modalLetterType">
                                        <option selected>Surat Rekomendasi Pemeriksaan di Faskes</option>
                                        <option>Surat Izin Tidak Masuk Sekolah karena Sakit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modalStartDate" class="form-label">Tanggal Awal</label>
                                    <input type="date" class="form-control" id="modalStartDate">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modalEndDate" class="form-label">Tanggal Akhir</label>
                                    <input type="date" class="form-control" id="modalEndDate">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="modalAdditionalNotes" class="form-label">Catatan Tambahan (Opsional)</label>
                            <textarea class="form-control" id="modalAdditionalNotes" rows="3" placeholder="Catatan tambahan jika diperlukan..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary">Buat Surat</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('letterType').addEventListener('change', function() {
            updatePreview();
        });
        
        document.getElementById('studentName').addEventListener('change', function() {
            updatePreview();
        });
        
        function updatePreview() {
            // This would update the preview content based on selected options
            // In a real implementation, this would fetch the auto-generated content
        }
    </script>
    @stack('scripts')
</body>
</html>