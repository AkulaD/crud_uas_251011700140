<header class="sticky-top bg-white border-bottom shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-primary" href="{{ route('home') }}">
                <i class="bi bi-pc-display-horizontal fs-4 me-2"></i>
                <span>LabInventaris SMKN 6</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('katalog') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('katalog') }}">
                            <i class="bi bi-grid me-1"></i> Katalog Alat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('panduan') ? 'active text-primary fw-semibold' : 'text-secondary' }}" href="{{ route('panduan') }}">
                            <i class="bi bi-info-circle me-1"></i> Panduan
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    @if(session()->has('user_id'))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill px-4 fw-medium">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-medium">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>
</header>