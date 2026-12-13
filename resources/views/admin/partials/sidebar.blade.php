@php
    $currentUser = Auth::user();
    $userName = $currentUser->username ?? 'Administrator';
    $userEmail = $currentUser->email ?? 'admin@lab.com';
    $userInitial = strtoupper(mb_substr($userName, 0, 1));
@endphp

<div class="d-flex flex-column h-100 bg-white border-end" style="width: 260px;">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                <i class="bi bi-pc-display-horizontal fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-primary lh-1">Lab SMKN 6</div>
                <small class="text-muted" style="font-size: 0.72rem;">Admin Workspace</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-1">
            <button type="button" class="btn btn-light border btn-sm rounded-3 d-none d-lg-inline-flex align-items-center justify-content-center text-secondary js-desktop-sidebar-close" style="width: 32px; height: 32px;" title="Tutup Sidebar">
                <i class="bi bi-layout-sidebar-inset"></i>
            </button>
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <div class="px-3 pt-3">
        <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light border">
            <div class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                {{ $userInitial }}
            </div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-dark text-truncate small lh-sm">{{ $userName }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ $userEmail }}</div>
            </div>
        </div>
    </div>

    <div class="p-3 flex-grow-1 overflow-auto">
        <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">
            Main Menu
        </div>
        <ul class="nav nav-pills flex-column gap-1 mb-4">
            <li class="nav-item">
                <a href="{{ route('admin.home') }}" class="nav-link d-flex align-items-center gap-2 rounded-3 {{ request()->routeIs('admin.home') ? 'active fw-semibold shadow-sm' : 'text-dark' }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.data_lab') }}" class="nav-link d-flex align-items-center gap-2 rounded-3 {{ request()->routeIs('admin.data_lab') ? 'active fw-semibold shadow-sm' : 'text-dark' }}">
                    <i class="bi bi-cpu"></i>
                    <span>Data Alat Lab</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.cek_kondisi') }}" class="nav-link d-flex align-items-center gap-2 rounded-3 {{ request()->routeIs('admin.cek_kondisi') ? 'active fw-semibold shadow-sm' : 'text-dark' }}">
                    <i class="bi bi-clipboard2-check"></i>
                    <span>Cek Kondisi Lab</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.lokasi') }}" class="nav-link d-flex align-items-center gap-2 rounded-3 {{ request()->routeIs('admin.lokasi') ? 'active fw-semibold shadow-sm' : 'text-dark' }}">
                    <i class="bi bi-geo-alt"></i>
                    <span>Lokasi Lab</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.users') }}" class="nav-link d-flex align-items-center gap-2 rounded-3 {{ request()->routeIs('admin.users') ? 'active fw-semibold shadow-sm' : 'text-dark' }}">
                    <i class="bi bi-people"></i>
                    <span>Manage Users</span>
                </a>
            </li>
        </ul>

        <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">
            Quick Access
        </div>
        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
                <a href="{{ route('home') }}" target="_blank" class="nav-link text-secondary d-flex align-items-center gap-2 rounded-3">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Lihat Tampilan</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="p-3 border-top mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 rounded-3 d-flex align-items-center justify-content-center gap-2 fw-medium">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>