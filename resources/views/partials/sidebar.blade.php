@once
    @push('styles')
    <style>
        .sidebar{width:150px;background:#fff;min-height:100vh;border-right:1px solid rgba(15,23,42,0.04)}
        @media (max-width:767.98px){.sidebar{display:none}}
    </style>
    @endpush
@endonce

<!-- Desktop sidebar -->
<aside class="sidebar d-none d-md-block p-4">
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px">S</div>
            <div>
                <div class="fw-bold">SIPKS</div>
                <div class="small text-muted">Perizinan Kesehatan</div>
            </div>
        </div>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="/dashboard"><i class="bi bi-house-door me-2"></i>Dashboard</a>
        <a class="nav-link" href="/health-service"><i class="bi bi-heart-pulse me-2"></i>Layanan Kesehatan</a>
        @if(auth()->user()->role === 'pengurus')
        <a class="nav-link" href="/manajemen-santri"><i class="bi bi-person-lines-fill me-2"></i>Santri</a>
        <a class="nav-link" href="/user-management"><i class="bi bi-people-fill me-2"></i>User Management</a>
        @endif
        <a class="nav-link mt-3 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
    </nav>
    <form id="logoutForm" method="POST" action="/logout">@csrf</form>
</aside>

<!-- Offcanvas (mobile) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">SIPKS</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="nav flex-column">
            <a class="nav-link" href="/dashboard"><i class="bi bi-house-door me-2"></i>Dashboard</a>
            <a class="nav-link" href="/health-service"><i class="bi bi-heart-pulse me-2"></i>Layanan Kesehatan</a>
            @if(auth()->user()->role === 'pengurus')
            <a class="nav-link" href="/manajemen-santri"><i class="bi bi-person-lines-fill me-2"></i>Santri</a>
            <a class="nav-link" href="/user-management"><i class="bi bi-people-fill me-2"></i>User Management</a>
            @endif
            <a class="nav-link mt-3 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logoutFormMobile').submit();"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
        </nav>
        <form id="logoutFormMobile" method="POST" action="/logout">@csrf</form>
    </div>
</div>
