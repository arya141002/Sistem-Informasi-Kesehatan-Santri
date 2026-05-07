<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen User — SIPKS</title>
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
        .user-card {background:white;border-radius:12px;padding:20px;margin-bottom:20px;}
        .role-badge {padding: 5px 12px; border-radius: 20px; font-size: 0.85em;}
        .role-admin {background-color: #fee2e2; color: #dc2626;}
        .role-wali {background-color: #dbeafe; color: #2563eb;}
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
                        <h2 class="mb-1">Manajemen User</h2>
                        <div class="text-muted">Kelola admin dan wali santri</div>
                    </div>
                    <div class="col-md-4 text-md-end text-start mt-2 mt-md-0">
                        <div class="small text-muted">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Total Admin</div>
                            <div class="value mt-3">{{ $adminCount ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Wali Santri</div>
                            <div class="value mt-3">{{ $waliCount ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Aktif Hari Ini</div>
                            <div class="value mt-3">5</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-start">
                            <div class="label">Total User</div>
                            <div class="value mt-3">{{ $totalCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Tambah User Baru</h4>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                <i class="bi bi-person-plus me-1"></i> Tambah User
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Telepon</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($users as $user)
                                            <tr>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    @if($user->role == 'pengurus')
                                                    <span class="badge role-badge role-admin">Admin</span>
                                                    @elseif($user->role == 'ortu')
                                                    <span class="badge role-badge role-wali">Wali Santri</span>
                                                    @else
                                                    <span class="badge role-badge">{{ ucfirst($user->role) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $user->phone ?: '-' }}</td>
                                                <td><span class="badge bg-success">Aktif</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editUser({{ $user->id }})"><i class="bi bi-pencil"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteUser({{ $user->id }}, '{{ addslashes($user->name) }}')"><i class="bi bi-trash"></i></button>
                                                </td>
                                            </tr>
                                            @endforeach
                                            @if($users->isEmpty())
                                            <tr>
                                                <td colspan="6" class="text-center">Tidak ada data user</td>
                                            </tr>
                                            @endif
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

    <!-- Modal Tambah User -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Tambah User Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="userName" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="userName" name="name" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="userEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="userEmail" name="email" placeholder="Masukkan email" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="userPhone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="userPhone" name="phone" placeholder="Masukkan nomor telepon">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="userRole" class="form-label">Role</label>
                                    <select class="form-select" id="userRole" name="role" required>
                                        <option selected value="">Pilih role...</option>
                                        <option value="pengurus">Admin</option>
                                        <option value="ortu">Wali Santri</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="userPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="userPassword" name="password" placeholder="Masukkan password" required>
                        </div>
                        <div class="mb-3">
                            <label for="userPasswordConfirm" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="userPasswordConfirm" name="password_confirmation" placeholder="Ulangi password" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="saveUser()">Simpan User</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit User Function
        function editUser(userId) {
            // Fetch user data and populate the edit modal
            fetch(`/api/user/${userId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('editUserName').value = data.user.name;
                        document.getElementById('editUserEmail').value = data.user.email;
                        document.getElementById('editUserPhone').value = data.user.phone || '';
                        document.getElementById('editUserRole').value = data.user.role;
                        // Store user ID in form data attribute
                        document.getElementById('editUserForm').dataset.userId = userId;
                        
                        const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
                        editModal.show();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memuat data user');
                });
        }
        
        // Delete User Function
        function deleteUser(userId, userName) {
            if (confirm(`Apakah Anda yakin ingin menghapus user ${userName}?`)) {
                fetch(`/user/${userId}/delete`, {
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
                        alert('Error: ' + (data.message || 'Gagal menghapus user'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus user');
                });
            }
        }
        
        // Save User Function
        function saveUser() {
            const form = document.getElementById('addUserForm');
            const formData = new FormData(form);
            
            fetch('/user/store', {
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
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                    modal.hide();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Gagal menyimpan user'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data');
            });
        }
        
        // Update User Function
        function updateUser() {
            const form = document.getElementById('editUserForm');
            const formData = new FormData(form);
            
            // Get user ID from the form action or data attribute
            const userId = document.getElementById('editUserForm').dataset.userId || 
                          document.getElementById('editUserForm').action.split('/')[2];
            
            fetch(`/user/${userId}/update`, {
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
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
                    modal.hide();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Gagal mengupdate user'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupdate data');
            });
        }
    </script>
    
    <!-- Modal Edit User -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editUserName" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="editUserName" name="name" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editUserEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="editUserEmail" name="email" placeholder="Masukkan email" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editUserPhone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="editUserPhone" name="phone" placeholder="Masukkan nomor telepon">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editUserRole" class="form-label">Role</label>
                                    <select class="form-select" id="editUserRole" name="role" required>
                                        <option value="">Pilih role...</option>
                                        <option value="pengurus">Admin</option>
                                        <option value="ortu">Wali Santri</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editUserPassword" class="form-label">Password (Kosongkan jika tidak ingin diubah)</label>
                            <input type="password" class="form-control" id="editUserPassword" name="password" placeholder="Masukkan password baru">
                        </div>
                        <div class="mb-3">
                            <label for="editUserPasswordConfirm" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="editUserPasswordConfirm" name="password_confirmation" placeholder="Ulangi password">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="updateUser()">Update User</button>
                </div>
            </div>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>