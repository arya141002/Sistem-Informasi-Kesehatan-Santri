<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokumen Kesehatan Santri — SIPKS</title>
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
        .attachment-card {background:white;border-radius:12px;padding:20px;margin-bottom:20px;}
        .file-preview {background: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 8px; padding: 30px; text-align: center; cursor: pointer; transition: all 0.3s;}
        .file-preview:hover {border-color: #3b82f6; background: #eff6ff;}
        .file-icon {font-size: 48px; color: #94a3b8; margin-bottom: 15px;}
        .file-item {background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 10px; display: flex; align-items: center; transition: all 0.2s;}
        .file-item:hover {box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); transform: translateY(-2px);}
        .file-icon-small {width: 40px; height: 40px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px; font-size: 18px; color: #64748b;}
        .file-info {flex: 1;}
        .progress {height: 8px; border-radius: 4px; overflow: hidden; background-color: #e2e8f0; margin-top: 5px;}
        .progress-bar {background-color: #3b82f6; height: 100%;}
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
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="stat-card text-start">
                            <div class="label">Jumlah File</div>
                            <div class="value mt-3">{{ $attachments ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h4 class="mb-3">Hasil Pemeriksaan</h4>
                        <div class="card">
                            <div class="card-body">
                                @if(isset($lampirans) && $lampirans->count() > 0)
                                    @foreach($lampirans as $lampiran)
                                    <div class="file-item">
                                        <div class="file-icon-small">
                                            @if(pathinfo($lampiran->file_lampiran, PATHINFO_EXTENSION) == 'pdf')
                                                <i class="bi bi-file-pdf text-danger"></i>
                                            @elseif(in_array(pathinfo($lampiran->file_lampiran, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                                <i class="bi bi-file-image text-info"></i>
                                            @elseif(in_array(pathinfo($lampiran->file_lampiran, PATHINFO_EXTENSION), ['doc', 'docx']))
                                                <i class="bi bi-file-word text-primary"></i>
                                            @else
                                                <i class="bi bi-file-earmark text-secondary"></i>
                                            @endif
                                        </div>
                                        <div class="file-info">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="mb-0">{{ basename($lampiran->file_lampiran) }}</h6>
                                                    <small class="text-muted">
                                                        {{ $lampiran->izin->santri->nama ?? 'Santri' }} • 
                                                        {{ $lampiran->keterangan ?? 'Dokumen Kesehatan' }} • 
                                                        {{ $lampiran->created_at->format('d M Y') }}
                                                        @if($lampiran->upload_count > 1)
                                                        <br><span class="badge bg-info">Upload ke-{{ $lampiran->upload_count }}</span>
                                                        @endif
                                                    </small>
                                                </div>
                                                <div>
                                                    <span class="badge bg-{{ pathinfo($lampiran->file_lampiran, PATHINFO_EXTENSION) == 'pdf' ? 'danger' : (in_array(pathinfo($lampiran->file_lampiran, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']) ? 'info' : 'primary') }}">
                                                        {{ strtoupper(pathinfo($lampiran->file_lampiran, PATHINFO_EXTENSION)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="progress mt-2">
                                                <div class="progress-bar" style="width: 100%"></div>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <a href="{{ asset('storage/' . $lampiran->file_lampiran) }}" class="btn btn-sm btn-outline-success me-1" title="Unduh" download>
                                                <i class="bi bi-download"></i>
                                            </a>
                                            @if(auth()->user()->role === 'pengurus')
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus" onclick="deleteAttachment({{ $lampiran->id }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-5">
                                        <i class="bi bi-file-earmark-x fs-1 text-muted"></i>
                                        <p class="mt-3 text-muted">Belum ada dokumen kesehatan</p>
                                        <small class="text-muted">Dokumen hasil pemeriksaan akan muncul di sini</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Upload -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Dokumen Kesehatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="uploadFile" class="form-label">Pilih File</label>
                            <input type="file" class="form-control" id="uploadFile" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                            <div class="form-text">Pilih satu atau lebih file untuk diupload (maksimal 10MB per file)</div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modalStudent" class="form-label">Nama Santri</label>
                                    <select class="form-select" id="modalStudent">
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
                                    <label for="modalCategory" class="form-label">Kategori Dokumen</label>
                                    <select class="form-select" id="modalCategory">
                                        <option selected>Pilih kategori...</option>
                                        <option>Hasil Laboratorium</option>
                                        <option>Radiologi</option>
                                        <option>Surat Keterangan Dokter</option>
                                        <option>Surat Rujukan</option>
                                        <option>Hasil USG</option>
                                        <option>Hasil EKG</option>
                                        <option>Lainnya</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="modalDescription" class="form-label">Deskripsi Dokumen</label>
                            <textarea class="form-control" id="modalDescription" rows="3" placeholder="Deskripsikan isi dokumen..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary">Upload File</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Check if this page was loaded after an upload redirect
        document.addEventListener('DOMContentLoaded', function() {
            // Show success message if redirected from upload
            if (document.referrer.includes('health-service') && window.location.href.includes('health-attachments')) {
                const successMessage = document.getElementById('uploadSuccessMessage');
                if (successMessage) {
                    successMessage.classList.remove('d-none');
                    // Auto-hide after 5 seconds
                    setTimeout(() => {
                        const alert = bootstrap.Alert.getInstance(successMessage);
                        if (alert) {
                            alert.close();
                        } else {
                            successMessage.classList.add('d-none');
                        }
                    }, 5000);
                }
            }
        });
        
        // View Attachment Function
        function viewAttachment(filePath) {
            // Open file in new tab
            window.open(filePath, '_blank');
        }
        
        // Delete Attachment Function
        function deleteAttachment(attachmentId) {
            if (confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
                fetch(`/attachment/${attachmentId}/delete`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                       document.head.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        alert(data.message);
                        // Refresh the page to show updated list
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus dokumen');
                });
            }
        }
        
        // Simulate drag and drop functionality
        const dropZone = document.getElementById('dropZone');
        
        dropZone.addEventListener('click', function() {
            document.getElementById('uploadFile').click();
        });
        
        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#3b82f6';
            this.style.backgroundColor = '#eff6ff';
        });
        
        dropZone.addEventListener('dragleave', function() {
            this.style.borderColor = '#dee2e6';
            this.style.backgroundColor = '#f8f9fa';
        });
        
        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#dee2e6';
            this.style.backgroundColor = '#f8f9fa';
            
            // Handle dropped files
            const files = e.dataTransfer.files;
            if(files.length > 0) {
                alert(`File ${files[0].name} siap diupload`);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>