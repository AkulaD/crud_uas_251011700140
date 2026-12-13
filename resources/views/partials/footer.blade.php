<footer class="bg-white border-top mt-auto">
    <div class="container py-4">
        <div class="row align-items-center justify-content-between g-3 pb-3 border-bottom">
            <div class="col-md-7 text-center text-md-start">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-1">
                    <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-pc-display-horizontal"></i>
                    </span>
                    <span class="fw-bold text-primary">Lab SMKN 6</span>
                </a>
                <p class="text-secondary small mb-0">
                    Portal Inventaris & Pengecekan Kelayakan Peralatan Laboratorium SMKN 6.
                </p>
            </div>

            <div class="col-md-5">
                <ul class="nav justify-content-center justify-content-md-end gap-3 small fw-medium">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link px-0 text-secondary">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('katalog') }}" class="nav-link px-0 text-secondary">Katalog Alat</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('panduan') }}" class="nav-link px-0 text-secondary">Panduan</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted text-center text-sm-start">
            <div>2026 &copy; Inventaris Lab SMKN 6</div>
            <div>Smart Lab Inventory System</div>
        </div>
    </div>
</footer>