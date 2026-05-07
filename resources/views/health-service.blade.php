<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan Kesehatan — SIPKS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('styles')
    <style>
        body{font-family:'Poppins',sans-serif;background:#f6f8fb}
        .stat{background:linear-gradient(180deg,#fff,#fbfdff);border-radius:12px;padding:18px}
        .hero-banner{height:160px;border-radius:12px;background-image:url('https://source.unsplash.com/1200x400/?medical,healthcare,clinic');background-size:cover;background-position:center}
        /* ensure main content spacing when sidebar is visible */
        @media (min-width:768px){ .content-wrap{margin-left:0px} }
        /* dashboard specific */
        .stat-card{min-width:250px;border-radius:14px;padding:28px 30px;background:#fff;box-shadow:0 8px 20px rgba(11,24,39,0.06);display:flex;flex-direction:column;justify-content:center;flex:1 1 0}
        .stat-card .label{color:#6b7280;font-size:0.95rem}
        .stat-card .value{font-size:48px;font-weight:600;color:#111827}
        .info-card{border-radius:10px}
        @media (max-width:991.98px){ .stat-card{min-width:220px} }
        .service-card {background:white;border-radius:12px;padding:20px;margin-bottom:20px;transition:transform 0.2s;cursor:pointer;}
        .service-card:hover {transform: translateY(-3px);box-shadow:0 6px 15px rgba(0,0,0,0.1);}
        .service-icon {width:60px;height:60px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:15px;}
        .bg-primary-light {background-color:rgba(59, 130, 246, 0.1);}
        .bg-success-light {background-color:rgba(16, 185, 129, 0.1);}
        .bg-warning-light {background-color:rgba(245, 158, 11, 0.1);}
        .bg-info-light {background-color:rgba(14, 165, 233, 0.1);}
        .bg-danger-light {background-color:rgba(239, 68, 68, 0.1);}
        .action-buttons button {margin-right: 5px;}
        
        /* Letter styles */
        .letter-template {
            font-family: 'Times New Roman', Times, serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .letter-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .letter-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .letter-subtitle {
            font-size: 14px;
            margin-bottom: 20px;
        }
        .letter-content {
            line-height: 1.6;
            font-size: 12px;
        }
        .letter-date {
            text-align: right;
            margin: 20px 0;
        }
        .letter-signature {
            margin-top: 40px;
            text-align: right;
        }
        .print-only {
            display: none;
        }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; }
            .letter-template { 
                box-shadow: none; 
                padding: 20px;
                margin: 0;
            }
        }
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
                        <h2 class="mb-1">Layanan Kesehatan</h2>
                        <div class="text-muted">Manajemen layanan kesehatan dan surat keterangan untuk santri</div>
                    </div>
                    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
                        <div class="small text-muted">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div class="hero-banner d-flex align-items-center justify-content-center position-relative">
                            <div class="position-absolute bottom-0 start-0 bg-dark bg-opacity-50 text-white p-3 w-100 text-center">
                                <h4 class="mb-1">Sistem Layanan Kesehatan Pondok Pesantren</h4>
                                <p class="mb-0">Manajemen kesehatan santri dan penerbitan surat keterangan kesehatan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card text-start">
                            <div class="label">Jumlah Santri</div>
                            <div class="value mt-3">{{ $santriCount ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card text-start">
                            <div class="label">Hasil Pemeriksaan</div>
                            <div class="value mt-3">{{ $hasilCount ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card text-start">
                            <div class="label">Surat Keterangan</div>
                            <div class="value mt-3">{{ $suratCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Data Surat Rekomendasi</h4>
                            @if(auth()->user()->role === 'pengurus')
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLetterModal">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Surat Rekomendasi
                            </button>
                            @endif
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nomor Surat</th>
                                                <th>Nama Santri</th>
                                                <th>Faskes Tujuan</th>
                                                <th>Tanggal Dibuat</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($letters as $letter)
                                            <tr>
                                                <td>{{ $letter->nomor_surat ?: 'SK-' . str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) . '/' . date('Y/m') }}</td>
                                                <td>{{ $letter->santri ? $letter->santri->nama : '-' }}</td>
                                                <td>{{ $letter->nama_faskes ?: '-' }}</td>
                                                <td>{{ $letter->tanggal_surat ? \Carbon\Carbon::parse($letter->tanggal_surat)->format('d M Y') : \Carbon\Carbon::parse($letter->created_at)->format('d M Y') }}</td>
                                                <td><span class="badge bg-success">Terkirim</span></td>
                                                <td class="action-buttons">
                                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewLetter({{ $letter->id }})">
                                                        <i class="bi bi-eye"></i> Lihat
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-info me-1" onclick="downloadLetter({{ $letter->id }})">
                                                        <i class="bi bi-download"></i> Unduh Rekomendasi
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-warning me-1" onclick="downloadPermission({{ $letter->id }})">
                                                        <i class="bi bi-download"></i> Unduh Izin Sekolah
                                                    </button>
                                                    @if(auth()->user()->role === 'pengurus')
                                                        <!-- View Results Button -->
                                                        <button class="btn btn-sm btn-outline-success me-1" onclick="viewExaminationResults({{ $letter->id }})" title="Lihat Hasil Pemeriksaan">
                                                            <i class="bi bi-file-earmark-medical"></i> Lihat Hasil
                                                        </button>
                                                        
                                                        @if($letter->can_upload ?? true)
                                                        <button class="btn btn-sm btn-outline-secondary" onclick="uploadResults({{ $letter->id }})">
                                                            <i class="bi bi-cloud-arrow-up"></i> Upload Hasil
                                                        </button>
                                                        @else
                                                        <span class="btn btn-sm btn-outline-secondary disabled" title="Upload maksimal telah tercapai">
                                                            <i class="bi bi-x-circle"></i> Upload Penuh
                                                        </span>
                                                        @endif
                                                    @else
                                                        <!-- For parents - View Results Button -->
                                                        <button class="btn btn-sm btn-outline-success" onclick="viewExaminationResults({{ $letter->id }})" title="Lihat Hasil Pemeriksaan">
                                                            <i class="bi bi-file-earmark-medical"></i> Lihat Hasil
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Belum ada data surat rekomendasi</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                
                                <nav aria-label="Page navigation">
                                    <ul class="pagination justify-content-center mt-4">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Buat Surat Rekomendasi -->
    <div class="modal fade" id="createLetterModal" tabindex="-1" aria-labelledby="createLetterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createLetterModalLabel">Tambah Surat Rekomendasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="letterForm" method="POST" action="{{ route('recommendation-letters.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="studentName" class="form-label">Nama Santri</label>
                                    <select class="form-select" id="studentName" name="santri_id" required>
                                        <option value="">Pilih santri...</option>
                                        @foreach(\App\Models\Santri::all() as $santri)
                                        <option value="{{ $santri->id }}">{{ $santri->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="faskesTujuan" class="form-label">Fasilitas Kesehatan Tujuan</label>
                                    <input type="text" class="form-control" id="faskesTujuan" name="nama_faskes" placeholder="Contoh: RSUD dr. Soekardjo, Puskesmas Ciputat, dll" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="keluhan" class="form-label">Keluhan/Kebutuhan Pemeriksaan</label>
                            <textarea class="form-control" id="keluhan" name="catatan" rows="3" placeholder="Jelaskan keluhan atau kebutuhan pemeriksaan..."></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggalSurat" class="form-label">Tanggal Surat</label>
                                    <input type="date" class="form-control" id="tanggalSurat" name="tanggal_surat" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomorSurat" class="form-label">Nomor Surat</label>
                                    <input type="text" class="form-control" id="nomorSurat" name="nomor_surat" placeholder="Contoh: SK/2026/001">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="saveLetter()">Simpan Surat</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Preview Letter -->
    <div class="modal fade" id="previewLetterModal" tabindex="-1" aria-labelledby="previewLetterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewLetterModalLabel">Preview Surat Rekomendasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="letterPreviewContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-success" onclick="printCurrentLetter()">
                        <i class="bi bi-printer"></i> Cetak
                    </button>
                    <button type="button" class="btn btn-primary" onclick="downloadCurrentLetter()">
                        <i class="bi bi-download"></i> Unduh PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload Hasil Pemeriksaan -->
    <div class="modal fade" id="uploadResultsModal" tabindex="-1" aria-labelledby="uploadResultsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadResultsModalLabel">Upload Hasil Pemeriksaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm">
                        <input type="hidden" id="letterId" name="letter_id">
                        <div class="mb-3">
                            <label for="hasilFile" class="form-label">File Hasil Pemeriksaan</label>
                            <input type="file" class="form-control" id="hasilFile" name="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                            <div class="form-text">Format yang didukung: PDF, JPG, PNG, DOC, DOCX</div>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Tambahkan keterangan hasil pemeriksaan..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="uploadResultsSubmit()">Upload</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentLetterData = null;

        // View Examination Results Function
        async function viewExaminationResults(letterId) {
            try {
                // Redirect to health attachments page filtered by this letter
                window.location.href = `/health-attachments?letter_id=${letterId}`;
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat membuka hasil pemeriksaan');
            }
        }
        
        // View Letter Function
        async function viewLetter(letterId) {
            try {
                const response = await fetch(`/api/letter/${letterId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    currentLetterData = result.data;
                    generateLetterPreview(currentLetterData);
                    const previewModal = new bootstrap.Modal(document.getElementById('previewLetterModal'));
                    previewModal.show();
                } else {
                    alert('Error: ' + (result.message || 'Gagal memuat data surat'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memuat data surat');
            }
        }

        // Generate Letter Preview
        function generateLetterPreview(data) {
            const content = `
                <div class="letter-template">
                    <div class="letter-header">
                        <div class="letter-title">SURAT REKOMENDASI PEMERIKSAAN KESEHATAN</div>
                        <div class="letter-subtitle">Nomor: ${data.nomor_surat}</div>
                    </div>
                    
                    <div class="letter-content">
                        <p>Kepada Yth.<br>
                        Pengelola ${data.faskes_tujuan}<br>
                        Di Tempat</p>
                        
                        <p>Dengan hormat,</p>
                        
                        <p>Sehubungan dengan adanya kebutuhan pemeriksaan kesehatan, dengan ini kami merekomendasikan santri kami untuk dilakukan pemeriksaan kesehatan di lembaga yang Bapak/Ibu pimpin.</p>
                        
                        <p>Data Santri:<br>
                        Nama: ${data.nama_santri}<br>
                        Keluhan/Kebutuhan: ${data.keluhan}</p>
                        
                        <p>Demikian surat rekomendasi ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>
                    </div>
                    
                    <div class="letter-date">
                        Tangerang Selatan, ${data.tanggal}
                    </div>
                    
                    <div class="letter-signature">
                        Hormat kami,<br><br><br><br>
                        <strong>${data.nama_pengurus}</strong><br>
                        Pengurus Pondok Pesantren
                    </div>
                </div>
            `;
            
            document.getElementById('letterPreviewContent').innerHTML = content;
        }

        // Print Letter Function
        function printLetter(letterId) {
            viewLetter(letterId);
        }

        // Print Current Letter
        function printCurrentLetter() {
            window.print();
        }

        // Download Letter Function
        function downloadLetter(letterId) {
            // Direct download using the route
            window.open(`/download/letter/${letterId}`, '_blank');
        }

        // Download School Permission Letter Function
        function downloadPermission(letterId) {
            // Direct download using the route for school permission
            window.open(`/download/permission/${letterId}`, '_blank');
        }

        // Download Current Letter as PDF (from preview modal)
        function downloadCurrentLetter() {
            if (currentLetterData && currentLetterData.id) {
                window.open(`/download/letter/${currentLetterData.id}`, '_blank');
            } else {
                alert('Silakan buka preview surat terlebih dahulu');
            }
        }

        // Upload Results Function
        async function uploadResults(letterId) {
            document.getElementById('letterId').value = letterId;
            
            // Check upload limit before showing modal
            try {
                const response = await fetch(`/api/check-upload-limit/${letterId}`);
                const result = await response.json();
                
                if (result.success) {
                    // Update modal content with upload information
                    const modalBody = document.querySelector('#uploadResultsModal .modal-body');
                    const uploadInfo = document.getElementById('uploadInfo');
                    
                    if (uploadInfo) {
                        uploadInfo.remove();
                    }
                    
                    const infoDiv = document.createElement('div');
                    infoDiv.id = 'uploadInfo';
                    infoDiv.className = 'alert alert-info mb-3';
                    infoDiv.innerHTML = `
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Informasi Upload:</strong><br>
                        Upload ke-${result.current_uploads} dari maksimal 3 kali<br>
                        ${result.remaining_uploads > 0 ? 
                            `<span class="text-success">Tersisa ${result.remaining_uploads} kali upload</span>` : 
                            `<span class="text-danger">Upload maksimal telah tercapai</span>`}
                    `;
                    
                    modalBody.insertBefore(infoDiv, modalBody.firstChild);
                    
                    // Disable upload button if limit reached
                    const uploadBtn = document.querySelector('#uploadResultsModal .btn-primary');
                    if (result.remaining_uploads <= 0) {
                        uploadBtn.disabled = true;
                        uploadBtn.textContent = 'Upload Maksimal Tercapai';
                    } else {
                        uploadBtn.disabled = false;
                        uploadBtn.textContent = 'Upload';
                    }
                }
            } catch (error) {
                console.error('Error checking upload limit:', error);
            }
            
            const uploadModal = new bootstrap.Modal(document.getElementById('uploadResultsModal'));
            uploadModal.show();
        }

        // Upload Results Submit Function
        async function uploadResultsSubmit() {
            const form = document.getElementById('uploadForm');
            const formData = new FormData(form);
            
            try {
                const response = await fetch('/api/upload-results', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Hasil pemeriksaan berhasil diupload! Dokumen akan ditampilkan di halaman Dokumen Kesehatan.');
                    form.reset();
                    const modal = bootstrap.Modal.getInstance(document.getElementById('uploadResultsModal'));
                    modal.hide();
                    
                    // Redirect to health attachments page to see the uploaded document
                    setTimeout(() => {
                        window.location.href = '/health-attachments';
                    }, 1500);
                } else {
                    alert('Error: ' + (result.message || 'Terjadi kesalahan'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupload data');
            }
        }

        // Save Letter Function
        async function saveLetter() {
            const form = document.getElementById('letterForm');
            const formData = new FormData(form);
            
            try {
                const response = await fetch("{{ route('recommendation-letters.store') }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    form.reset();
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createLetterModal'));
                    modal.hide();
                    
                    // Refresh the page to show the new entry
                    location.reload();
                } else {
                    alert('Error: ' + (result.message || 'Terjadi kesalahan'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>