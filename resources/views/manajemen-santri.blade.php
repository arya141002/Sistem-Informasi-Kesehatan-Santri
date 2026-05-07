<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Santri — SIPKS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        .santri-card {background:white;border-radius:12px;padding:20px;margin-bottom:20px;}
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
                        <h2 class="mb-1">Manajemen Santri</h2>
                        <div class="text-muted">Kelola data santri dan wali santri</div>
                    </div>
                    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
                        <div class="small text-muted">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Total Santri</div>
                            <div class="value mt-3">{{ $santriCount ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Laki-laki</div>
                            <div class="value mt-3">{{ $maleCount ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Perempuan</div>
                            <div class="value mt-3">{{ $femaleCount ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Wali Terdaftar</div>
                            <div class="value mt-3">{{ $waliCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Tambah Santri Baru</h4>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSantriModal">
                                <i class="bi bi-person-plus me-1"></i> Tambah Santri
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>NIS</th>
                                                <th>Nama Santri</th>
                                                <th>Kelas</th>
                                                <th>Asrama</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Wali Santri</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($santris as $santri)
                                            <tr>
                                                <td>{{ $santri->nis }}</td>
                                                <td>{{ $santri->nama }}</td>
                                                <td>{{ $santri->kelas }}</td>
                                                <td>{{ $santri->asrama }}</td>
                                                <td>{{ $santri->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                                <td>{{ $santri->orangtua ? $santri->orangtua->name : '-' }}</td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editSantri({{ $santri->id }})"><i class="bi bi-pencil"></i></button>
                                                    <button class="btn btn-sm btn-outline-success me-1" onclick="viewHealthRecord({{ $santri->id }})"><i class="bi bi-file-earmark-medical"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSantri({{ $santri->id }}, '{{ addslashes($santri->nama) }}')"><i class="bi bi-trash"></i></button>
                                                </td>
                                            </tr>
                                            @endforeach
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

    <!-- Modal Tambah Santri -->
    <div class="modal fade" id="addSantriModal" tabindex="-1" aria-labelledby="addSantriModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addSantriModalLabel">Tambah Santri Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addSantriForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nis" class="form-label">NIS (Nomor Induk Santri)</label>
                                    <input type="text" class="form-control" id="nis" name="nis" placeholder="Contoh: STI001" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Santri</label>
                                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama santri" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <input type="text" class="form-control" id="kelas" name="kelas" placeholder="Contoh: MTs 1A" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="asrama" class="form-label">Asrama</label>
                                    <input type="text" class="form-control" id="asrama" name="asrama" placeholder="Contoh: Asrama Putra 1">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" id="jenisKelamin" name="jenis_kelamin" required>
                                        <option selected value="">Pilih jenis kelamin...</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="waliSantri" class="form-label">Wali Santri</label>
                                    <select class="form-select" id="waliSantri" name="orangtua_id">
                                        <option selected value="">Pilih wali santri...</option>
                                        @foreach(\App\Models\User::where('role', 'ortu')->get() as $wali)
                                        <option value="{{ $wali->id }}">{{ $wali->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="saveSantri()">Simpan Santri</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit Santri Function
        function editSantri(santriId) {
            // Fetch santri data and populate the edit modal
            fetch(`/api/santri/${santriId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('editNis').value = data.santri.nis;
                        document.getElementById('editNama').value = data.santri.nama;
                        document.getElementById('editKelas').value = data.santri.kelas;
                        document.getElementById('editAsrama').value = data.santri.asrama;
                        document.getElementById('editJenisKelamin').value = data.santri.jenis_kelamin;
                        document.getElementById('editWaliSantri').value = data.santri.orangtua_id;
                        document.getElementById('editSantriForm').setAttribute('action', `/santri/${santriId}/update`);
                        
                        const editModal = new bootstrap.Modal(document.getElementById('editSantriModal'));
                        editModal.show();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memuat data santri');
                });
        }
        
        // Delete Santri Function
        function deleteSantri(santriId, santriName) {
            if (confirm(`Apakah Anda yakin ingin menghapus santri ${santriName}?`)) {
                fetch(`/santri/${santriId}/delete`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : document.head.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Gagal menghapus santri'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus santri');
                });
            }
        }
        
        // View Health Record Function
        function viewHealthRecord(santriId) {
            // Redirect to health record page for this santri
            window.location.href = `/health-record/${santriId}`;
        }
        
        // Save Santri Function
        function saveSantri() {
            const form = document.getElementById('addSantriForm');
            const formData = new FormData(form);
            
            fetch('/santri/store', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : document.head.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    form.reset();
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addSantriModal'));
                    modal.hide();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Gagal menyimpan santri'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data');
            });
        }
    </script>
    
    <!-- Modal Edit Santri -->
    <div class="modal fade" id="editSantriModal" tabindex="-1" aria-labelledby="editSantriModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editSantriModalLabel">Edit Santri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editSantriForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editNis" class="form-label">NIS (Nomor Induk Santri)</label>
                                    <input type="text" class="form-control" id="editNis" name="nis" placeholder="Contoh: STI001" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editNama" class="form-label">Nama Santri</label>
                                    <input type="text" class="form-control" id="editNama" name="nama" placeholder="Masukkan nama santri" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editKelas" class="form-label">Kelas</label>
                                    <input type="text" class="form-control" id="editKelas" name="kelas" placeholder="Contoh: MTs 1A" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editAsrama" class="form-label">Asrama</label>
                                    <input type="text" class="form-control" id="editAsrama" name="asrama" placeholder="Contoh: Asrama Putra 1">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editJenisKelamin" class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" id="editJenisKelamin" name="jenis_kelamin" required>
                                        <option value="">Pilih jenis kelamin...</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editWaliSantri" class="form-label">Wali Santri</label>
                                    <select class="form-select" id="editWaliSantri" name="orangtua_id">
                                        <option value="">Pilih wali santri...</option>
                                        @foreach(\App\Models\User::where('role', 'ortu')->get() as $wali)
                                        <option value="{{ $wali->id }}">{{ $wali->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" form="editSantriForm">Update Santri</button>
                </div>
            </div>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>