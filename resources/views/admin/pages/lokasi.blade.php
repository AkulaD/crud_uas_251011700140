@extends('admin.layouts.app')

@section('title', 'Lokasi Lab - SMKN 6')
@section('page-title', 'Lokasi Laboratorium')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-1">
            <i class="bi bi-geo-alt text-primary me-1"></i> Manajemen Ruangan & Lokasi Lab
        </h5>
        <p class="text-secondary small mb-0">Kelola daftar ruangan laboratorium serta keterangan gedung dan lantai penempatan aset.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm" data-bs-toggle="modal" data-bs-target="#createLocationModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Gagal menyimpan data lokasi, periksa kembali input berikut:</span>
        </div>
        <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
        <form id="live-filter-form" action="{{ route('admin.lokasi') }}" method="GET" class="row g-2 g-md-3 align-items-end">
            <div class="col-md-11">
                <label for="search" class="form-label small fw-semibold text-secondary mb-1">Live Search Lokasi Lab</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-search" id="search-icon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="search-spinner" role="status" aria-hidden="true"></span>
                    </span>
                    <input type="text" name="search" id="search" class="form-control bg-light border-start-0" placeholder="Ketik nama ruangan lab atau lokasi gedung/lantai..." value="{{ request('search') }}" autocomplete="off">
                </div>
            </div>
            <div class="col-md-1 d-grid">
                <button type="button" id="reset-filter-btn" class="btn btn-outline-secondary {{ request()->filled('search') ? '' : 'd-none' }}" title="Reset Pencarian">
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
                    <th class="ps-3 ps-md-4" style="width: 60px;">No</th>
                    <th>Nama Ruangan Lab</th>
                    <th>Gedung / Lantai</th>
                    <th>Jumlah Perangkat</th>
                    <th>Dibuat Pada</th>
                    <th class="pe-3 pe-md-4 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($locations as $index => $loc)
                    @php
                        $unitCount = $equipmentCounts[$loc->nama_lokasi] ?? 0;
                    @endphp
                    <tr>
                        <td class="ps-3 ps-md-4 text-muted small">{{ $locations->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                    <i class="bi bi-building"></i>
                                </span>
                                <span class="fw-semibold text-dark">{{ $loc->nama_lokasi }}</span>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $loc->lantai_gedung ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.data_lab', ['lokasi' => $loc->nama_lokasi]) }}" class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 text-decoration-none fw-semibold" title="Lihat daftar alat di ruangan ini">
                                {{ $unitCount }} Unit Alat
                            </a>
                        </td>
                        <td class="text-muted small">{{ $loc->created_at ? $loc->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}</td>
                        <td class="pe-3 pe-md-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border text-warning" title="Edit Lokasi" data-bs-toggle="modal" data-bs-target="#editLocationModal{{ $loc->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                @if($unitCount > 0)
                                    <button type="button" class="btn btn-sm btn-light border text-muted" title="Tidak dapat dihapus karena masih terdapat {{ $unitCount }} alat di ruangan ini" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-light border text-danger" title="Hapus Lokasi" data-bs-toggle="modal" data-bs-target="#deleteLocationModal{{ $loc->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-geo-alt fs-2 d-block mb-2"></i>
                            Belum ada data lokasi ruangan laboratorium yang sesuai pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top px-3 px-md-4 py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <div class="text-muted small">
            @if($locations->total() > 0)
                Showing {{ $locations->firstItem() }} to {{ $locations->lastItem() }} of {{ $locations->total() }} entries
            @else
                Showing 0 entries
            @endif
        </div>
        @if($locations->hasPages())
            <div class="mb-0">{{ $locations->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>

<div class="modal fade" id="createLocationModal" tabindex="-1" aria-labelledby="createLocationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.lokasi.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_modal" value="create">
                <div class="modal-header border-bottom px-4 py-3">
                    <h6 class="modal-title fw-bold text-dark" id="createLocationModalLabel">
                        <i class="bi bi-plus-circle text-primary me-1"></i> Tambah Ruangan Lab Baru
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="create_nama_lokasi" class="form-label small fw-semibold">Nama Ruangan Lab <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lokasi" id="create_nama_lokasi" class="form-control" placeholder="Contoh: Lab Multimedia & Desain" value="{{ old('_modal') === 'create' ? old('nama_lokasi') : '' }}" required>
                    </div>
                    <div class="mb-0">
                        <label for="create_lantai_gedung" class="form-label small fw-semibold">Lokasi Gedung / Lantai</label>
                        <input type="text" name="lantai_gedung" id="create_lantai_gedung" class="form-control" placeholder="Contoh: Lantai 2, Gedung B" value="{{ old('_modal') === 'create' ? old('lantai_gedung') : '' }}">
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">
                        <i class="bi bi-save me-1"></i> Simpan Lokasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modals-container">
    @foreach($locations as $loc)
        @php
            $modalUnitCount = $equipmentCounts[$loc->nama_lokasi] ?? 0;
        @endphp

        <div class="modal fade" id="editLocationModal{{ $loc->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('admin.lokasi.update', $loc->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_modal" value="edit_{{ $loc->id }}">
                        <div class="modal-header border-bottom px-4 py-3">
                            <h6 class="modal-title fw-bold text-dark">
                                <i class="bi bi-pencil-square text-warning me-1"></i> Edit Lokasi ({{ $loc->nama_lokasi }})
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Ruangan Lab <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lokasi" class="form-control" value="{{ old('_modal') === 'edit_' . $loc->id ? old('nama_lokasi') : $loc->nama_lokasi }}" required>
                                @if($modalUnitCount > 0)
                                    <div class="form-text text-primary" style="font-size: 0.72rem;">
                                        Mengubah nama ruangan ini akan otomatis memperbarui lokasi pada {{ $modalUnitCount }} unit alat terkait.
                                    </div>
                                @endif
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-semibold">Lokasi Gedung / Lantai</label>
                                <input type="text" name="lantai_gedung" class="form-control" placeholder="Contoh: Lantai 2, Gedung B" value="{{ old('_modal') === 'edit_' . $loc->id ? old('lantai_gedung') : $loc->lantai_gedung }}">
                            </div>
                        </div>
                        <div class="modal-footer border-top px-4 py-3">
                            <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">
                                <i class="bi bi-check-lg me-1"></i> Update Lokasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if($modalUnitCount === 0)
            <div class="modal fade" id="deleteLocationModal{{ $loc->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow rounded-4">
                        <form action="{{ route('admin.lokasi.destroy', $loc->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-body p-4 text-center">
                                <div class="bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                                    <i class="bi bi-trash fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Hapus Lokasi Lab?</h6>
                                <p class="text-secondary small mb-3">Ruangan <strong>{{ $loc->nama_lokasi }}</strong> akan dihapus permanen dari daftar lokasi.</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-light border rounded-pill px-3 w-100" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger rounded-pill px-3 w-100 fw-medium">Hapus</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('live-filter-form');
    const searchInput = document.getElementById('search');
    const resetBtn = document.getElementById('reset-filter-btn');
    const searchIcon = document.getElementById('search-icon');
    const searchSpinner = document.getElementById('search-spinner');
    const tableWrapper = document.getElementById('table-wrapper');
    const modalsContainer = document.getElementById('modals-container');
    const baseUrl = "{{ route('admin.lokasi') }}";

    let debounceTimer = null;
    let currentController = null;

    function buildQueryParams(page = null) {
        const params = new URLSearchParams();
        const searchVal = searchInput.value.trim();

        if (searchVal !== '') params.set('search', searchVal);
        if (page && page !== '1') params.set('page', page);

        return params;
    }

    function updateUiState(params) {
        resetBtn.classList.toggle('d-none', !params.has('search'));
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

    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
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
        let targetId = null;

        if (modalName === 'create') {
            targetId = 'createLocationModal';
        } else if (modalName && modalName.startsWith('edit_')) {
            targetId = 'editLocationModal' + modalName.replace('edit_', '');
        }

        if (targetId) {
            const modalEl = document.getElementById(targetId);
            if (modalEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalEl).show();
            }
        }
    @endif
});
</script>
@endsection