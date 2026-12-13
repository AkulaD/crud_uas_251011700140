@extends('admin.layouts.app')

@section('title', 'Cek Kondisi Alat Lab - SMKN 6')
@section('page-title', 'Cek Kondisi Peralatan Lab')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Gagal memperbarui hasil pengecekan:</span>
        </div>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(!$hasSelection)
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-dark mb-1">
                <i class="bi bi-clipboard2-check text-primary me-1"></i> Cek Kondisi Peralatan Lab
            </h5>
            <p class="text-secondary small mb-0">Pilih ruangan laboratorium untuk mulai memeriksa kelayakan perangkat.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.cek_kondisi.pdf') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-2 fw-medium">
                <i class="bi bi-file-earmark-pdf me-1"></i> Preview PDF Semua
            </a>
            <a href="{{ route('admin.cek_kondisi', ['lokasi' => 'all']) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-medium shadow-sm">
                <i class="bi bi-list-ul me-1"></i> Semua Alat
            </a>
        </div>
    </div>

    <div class="row g-3">
        @forelse($roomCards as $room)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                                    <i class="bi bi-building fs-5"></i>
                                </div>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold">
                                    {{ $room['total'] }} Unit
                                </span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">{{ $room['nama_lokasi'] }}</h6>
                            <p class="text-muted small mb-3">{{ $room['lantai_gedung'] ?? 'Gedung Laboratorium SMKN 6' }}</p>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                    Baik: {{ $room['good'] }}
                                </span>
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                    Perbaikan: {{ $room['maintenance'] }}
                                </span>
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                    Rusak: {{ $room['broken'] }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('admin.cek_kondisi', ['lokasi' => $room['nama_lokasi']]) }}" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-medium">
                            Pilih Ruangan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5 text-center text-muted">
                        <i class="bi bi-building-x fs-2 d-block mb-2"></i>
                        Belum ada data ruangan laboratorium yang terdaftar.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@else
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3 min-w-0">
            <a href="{{ route('admin.cek_kondisi') }}" class="btn btn-light border rounded-pill px-3 py-2 fw-medium flex-shrink-0">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <div class="min-w-0">
                <h5 class="fw-bold text-dark mb-0 text-truncate">
                    @if($selectedLokasi && $selectedLokasi !== 'all')
                        {{ $selectedLokasi }}
                    @else
                        Semua Ruangan Laboratorium
                    @endif
                </h5>
                <p class="text-secondary small mb-0 text-truncate">
                    @if($selectedLokasi && $selectedLokasi !== 'all')
                        {{ $activeLocationMeta->lantai_gedung ?? 'Daftar perangkat untuk pemeriksaan kondisi' }}
                    @else
                        Menampilkan seluruh peralatan dari semua ruangan lab
                    @endif
                </p>
            </div>
        </div>
        <div class="flex-shrink-0">
            <a id="preview-room-pdf-btn" href="{{ route('admin.cek_kondisi.pdf', request()->only(['search', 'lokasi', 'kondisi'])) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-4 py-2 fw-medium">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                <span id="preview-room-pdf-label">
                    {{ ($selectedLokasi && $selectedLokasi !== 'all') ? 'Preview PDF' : 'Preview PDF Semua' }}
                </span>
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form id="live-filter-form" action="{{ route('admin.cek_kondisi') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="search" class="form-label small fw-semibold text-secondary mb-1">Cari Perangkat</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search" id="search-icon"></i>
                            <span class="spinner-border spinner-border-sm text-primary d-none" id="search-spinner" role="status" aria-hidden="true"></span>
                        </span>
                        <input type="text" name="search" id="search" class="form-control bg-light border-start-0" placeholder="Ketik ID alat, nama alat, atau jenis..." value="{{ request('search') }}" autocomplete="off">
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="lokasi" class="form-label small fw-semibold text-secondary mb-1">Ruangan Lab</label>
                    <select name="lokasi" id="lokasi" class="form-select form-select-sm bg-light">
                        <option value="all" {{ $selectedLokasi === 'all' ? 'selected' : '' }}>Semua Ruangan</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->nama_lokasi }}" {{ $selectedLokasi === $loc->nama_lokasi ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="kondisi" class="form-label small fw-semibold text-secondary mb-1">Status Kondisi</label>
                    <select name="kondisi" id="kondisi" class="form-select form-select-sm bg-light">
                        <option value="">Semua Status</option>
                        <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Perbaikan" {{ request('kondisi') === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                        <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="button" id="reset-filter-btn" class="btn btn-sm btn-outline-secondary {{ request()->anyFilled(['search', 'kondisi']) ? '' : 'd-none' }}" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="table-wrapper" class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-nowrap mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3 ps-md-4">No</th>
                        <th>Foto</th>
                        <th>ID Alat</th>
                        <th>Nama Alat</th>
                        <th>Jenis</th>
                        @if($selectedLokasi === 'all' || !$selectedLokasi)
                            <th>Lokasi</th>
                        @endif
                        <th>Kondisi</th>
                        <th>Last Check</th>
                        <th class="pe-3 pe-md-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipments as $index => $item)
                        @php
                            $imgUrl = $item->gambar
                                ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('images/' . $item->gambar))
                                : 'https://placehold.co/120x80/f8f9fa/0d6efd?text=No+Image';
                            $badgeClass = match($item->kondisi) {
                                'Baik' => 'bg-success',
                                'Perbaikan' => 'bg-warning text-dark',
                                default => 'bg-danger',
                            };
                            $badgeIcon = match($item->kondisi) {
                                'Baik' => 'bi-check-circle-fill',
                                'Perbaikan' => 'bi-tools',
                                default => 'bi-x-circle-fill',
                            };
                        @endphp
                        <tr>
                            <td class="ps-3 ps-md-4 text-muted small">{{ $equipments->firstItem() + $index }}</td>
                            <td>
                                <img src="{{ $imgUrl }}" alt="{{ $item->nama_alat }}" class="rounded-3 border object-fit-cover" style="width: 54px; height: 40px;">
                            </td>
                            <td><span class="badge bg-dark-subtle text-dark border rounded-pill px-3 py-1 fw-semibold">{{ $item->id_alat }}</span></td>
                            <td class="fw-semibold text-dark">{{ $item->nama_alat }}</td>
                            <td><span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-medium">{{ $item->jenis }}</span></td>
                            @if($selectedLokasi === 'all' || !$selectedLokasi)
                                <td class="text-secondary small">{{ $item->lokasi }}</td>
                            @endif
                            <td>
                                <span class="badge {{ $badgeClass }} rounded-pill px-3">
                                    <i class="bi {{ $badgeIcon }} me-1"></i> {{ $item->kondisi }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $item->terakhir_pengecekan ? $item->terakhir_pengecekan->format('d M Y') : '-' }}</td>
                            <td class="pe-3 pe-md-4 text-end">
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-medium" data-bs-toggle="modal" data-bs-target="#checkModal{{ $item->id }}">
                                    <i class="bi bi-clipboard-check me-1"></i> Cek Kondisi
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ ($selectedLokasi === 'all' || !$selectedLokasi) ? 9 : 8 }}" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard-x fs-2 d-block mb-2"></i>
                                Tidak ada data peralatan pada ruangan atau filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white border-top px-3 px-md-4 py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div class="text-muted small">
                @if($equipments->total() > 0)
                    Showing {{ $equipments->firstItem() }} to {{ $equipments->lastItem() }} of {{ $equipments->total() }} entries
                @else
                    Showing 0 entries
                @endif
            </div>
            @if($equipments->hasPages())
                <div class="mb-0">{{ $equipments->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>

    <div id="modals-container">
        @foreach($equipments as $item)
            @php
                $modalImgUrl = $item->gambar
                    ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('images/' . $item->gambar))
                    : 'https://placehold.co/600x400/f8f9fa/0d6efd?text=No+Image';
                $selectedKondisi = old('_modal') === 'check_' . $item->id ? old('kondisi') : $item->kondisi;
            @endphp

            <div class="modal fade" id="checkModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-4">
                        <form action="{{ route('admin.cek_kondisi.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_modal" value="check_{{ $item->id }}">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="lokasi" value="{{ request('lokasi') }}">
                            <input type="hidden" name="kondisi_filter" value="{{ request('kondisi') }}">
                            <input type="hidden" name="page" value="{{ request('page') }}">

                            <div class="modal-header border-bottom px-4 py-3">
                                <h6 class="modal-title fw-bold text-dark">
                                    <i class="bi bi-clipboard2-check text-primary me-1"></i> Input Hasil Pengecekan ({{ $item->id_alat }})
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body p-4">
                                <div class="d-flex align-items-center gap-3 bg-light border rounded-4 p-3 mb-3">
                                    <img src="{{ $modalImgUrl }}" alt="{{ $item->nama_alat }}" class="rounded-3 border object-fit-cover flex-shrink-0" style="width: 64px; height: 48px;">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->nama_alat }}</div>
                                        <div class="small text-secondary">{{ $item->jenis }} &bull; {{ $item->lokasi }}</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Status Kondisi Hasil Pengecekan <span class="text-danger">*</span></label>
                                    <select name="kondisi" class="form-select js-kondisi-select" required>
                                        <option value="Baik" {{ $selectedKondisi === 'Baik' ? 'selected' : '' }}>Baik (Layak Pakai)</option>
                                        <option value="Perbaikan" {{ $selectedKondisi === 'Perbaikan' ? 'selected' : '' }}>Perbaikan (Perlu Servis / Kalibrasi)</option>
                                        <option value="Rusak" {{ $selectedKondisi === 'Rusak' ? 'selected' : '' }}>Rusak (Tidak Layak Pakai)</option>
                                    </select>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label small fw-semibold">Tanggal Pengecekan (Last Check) <span class="text-danger">*</span></label>
                                    <input type="date" name="terakhir_pengecekan" class="form-control js-last-check-input" value="{{ old('_modal') === 'check_' . $item->id ? old('terakhir_pengecekan') : now('Asia/Jakarta')->toDateString() }}" required>
                                    <div class="form-text" style="font-size: 0.72rem;">Otomatis diisi tanggal hari ini saat status kondisi diubah.</div>
                                </div>
                            </div>

                            <div class="modal-footer border-top px-4 py-3">
                                <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">
                                    <i class="bi bi-check-lg me-1"></i> Simpan Hasil Cek
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    function getTodayLocalDate() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    document.addEventListener('change', function (e) {
        const statusSelect = e.target.closest('.js-kondisi-select');
        if (!statusSelect) return;

        const parentForm = statusSelect.closest('form');
        if (!parentForm) return;

        const lastCheckInput = parentForm.querySelector('.js-last-check-input');
        if (!lastCheckInput) return;

        lastCheckInput.value = getTodayLocalDate();
        lastCheckInput.classList.add('border-primary', 'bg-primary-subtle');
        setTimeout(function () {
            lastCheckInput.classList.remove('border-primary', 'bg-primary-subtle');
        }, 800);
    });

    const filterForm = document.getElementById('live-filter-form');
    if (!filterForm) return;

    const searchInput = document.getElementById('search');
    const lokasiSelect = document.getElementById('lokasi');
    const kondisiSelect = document.getElementById('kondisi');
    const resetBtn = document.getElementById('reset-filter-btn');
    const searchIcon = document.getElementById('search-icon');
    const searchSpinner = document.getElementById('search-spinner');
    const previewRoomPdfBtn = document.getElementById('preview-room-pdf-btn');
    const previewRoomPdfLabel = document.getElementById('preview-room-pdf-label');
    const tableWrapper = document.getElementById('table-wrapper');
    const modalsContainer = document.getElementById('modals-container');
    const baseUrl = "{{ route('admin.cek_kondisi') }}";
    const pdfBaseUrl = "{{ route('admin.cek_kondisi.pdf') }}";

    let debounceTimer = null;
    let currentController = null;

    function buildQueryParams(page = null) {
        const params = new URLSearchParams();
        const searchVal = searchInput.value.trim();
        const lokasiVal = lokasiSelect.value;
        const kondisiVal = kondisiSelect.value;

        if (searchVal !== '') params.set('search', searchVal);
        if (lokasiVal !== '') params.set('lokasi', lokasiVal);
        if (kondisiVal !== '') params.set('kondisi', kondisiVal);
        if (page && page !== '1') params.set('page', page);

        return params;
    }

    function updateUiState(params) {
        const hasFilter = params.has('search') || params.has('kondisi');
        resetBtn.classList.toggle('d-none', !hasFilter);

        const pdfParams = new URLSearchParams(params.toString());
        pdfParams.delete('page');
        const pdfQuery = pdfParams.toString();
        previewRoomPdfBtn.href = pdfQuery ? `${pdfBaseUrl}?${pdfQuery}` : pdfBaseUrl;

        const selectedRoom = lokasiSelect.value;
        previewRoomPdfLabel.textContent = (selectedRoom && selectedRoom !== 'all')
            ? 'Preview PDF'
            : 'Preview PDF Semua';
    }

    async function fetchTableData(targetUrl) {
        if (currentController) {
            currentController.abort();
        }
        currentController = new AbortController();

        searchIcon.classList.add('d-none');
        searchSpinner.classList.remove('d-none');
        tableWrapper.style.opacity = '0.6';

        try {
            const response = await fetch(targetUrl, {
                signal: currentController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) return;

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newTableWrapper = doc.getElementById('table-wrapper');
            const newModalsContainer = doc.getElementById('modals-container');

            if (newTableWrapper) {
                tableWrapper.innerHTML = newTableWrapper.innerHTML;
            }
            if (newModalsContainer && modalsContainer) {
                modalsContainer.innerHTML = newModalsContainer.innerHTML;
            }

            window.history.replaceState({}, '', targetUrl);
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
            }
        } finally {
            searchSpinner.classList.add('d-none');
            searchIcon.classList.remove('d-none');
            tableWrapper.style.opacity = '1';
        }
    }

    function triggerLiveFilter(page = null) {
        const params = buildQueryParams(page);
        updateUiState(params);
        const queryString = params.toString();
        const targetUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;
        fetchTableData(targetUrl);
    }

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        triggerLiveFilter();
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            triggerLiveFilter();
        }, 300);
    });

    lokasiSelect.addEventListener('change', function () {
        const params = buildQueryParams();
        window.location.href = `${baseUrl}?${params.toString()}`;
    });

    kondisiSelect.addEventListener('change', function () {
        triggerLiveFilter();
    });

    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        kondisiSelect.value = '';
        triggerLiveFilter();
    });

    tableWrapper.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.pagination a.page-link');
        if (!pageLink) return;

        e.preventDefault();
        const url = new URL(pageLink.href);
        const page = url.searchParams.get('page') || '1';
        triggerLiveFilter(page);
        tableWrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    @if($errors->any())
        const modalName = @json(old('_modal'));
        if (modalName && modalName.startsWith('check_')) {
            const modalEl = document.getElementById('checkModal' + modalName.replace('check_', ''));
            if (modalEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalEl).show();
            }
        }
    @endif
});
</script>
@endsection