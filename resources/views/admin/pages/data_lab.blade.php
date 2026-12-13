@extends('admin.layouts.app')

@section('title', 'Manage Data Alat Lab - SMKN 6')
@section('page-title', 'Data Peralatan Lab')

@section('content')
@php
    $categoryOptions = [
        'Perangkat Jaringan',
        'Perangkat Elektronik',
        'Komputer & Server',
        'Perangkat IoT',
        'Aksesori Jaringan',
        'Perangkat Multimedia',
    ];
    $conditionOptions = [
        'Baik' => 'Baik (Layak Pakai)',
        'Perbaikan' => 'Perbaikan (Perlu Servis / Kalibrasi)',
        'Rusak' => 'Rusak (Tidak Layak Pakai)',
    ];
@endphp

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-1">
            <i class="bi bi-cpu text-primary me-1"></i> Master Data Peralatan Laboratorium
        </h5>
        <p class="text-secondary small mb-0">Kelola pendataan perangkat praktikum, penempatan ruangan, serta status kelayakan alat.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a id="preview-pdf-btn" target="_blank" href="{{ route('admin.pdf', request()->query()) }}" class="btn btn-outline-danger rounded-pill px-3 fw-medium">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
        </a>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm" data-bs-toggle="modal" data-bs-target="#createEquipmentModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Alat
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

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Gagal menyimpan data, silakan periksa kembali input berikut:</span>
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
        <form id="live-filter-form" action="{{ route('admin.data_lab') }}" method="GET" class="row g-2 g-md-3 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label small fw-semibold text-secondary mb-1">Live Search</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-search" id="search-icon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="search-spinner" role="status" aria-hidden="true"></span>
                    </span>
                    <input type="text" name="search" id="search" class="form-control bg-light border-start-0" placeholder="Ketik ID alat, nama alat, jenis, atau lokasi..." value="{{ request('search') }}" autocomplete="off">
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <label for="lokasi" class="form-label small fw-semibold text-secondary mb-1">Filter Lokasi Lab</label>
                <select name="lokasi" id="lokasi" class="form-select bg-light">
                    <option value="">Semua Ruangan</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->nama_lokasi }}" {{ request('lokasi') === $loc->nama_lokasi ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3">
                <label for="kondisi" class="form-label small fw-semibold text-secondary mb-1">Filter Status</label>
                <select name="kondisi" id="kondisi" class="form-select bg-light">
                    <option value="">Semua Status</option>
                    <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Perbaikan" {{ request('kondisi') === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>
            <div class="col-md-1 d-grid">
                <button type="button" id="reset-filter-btn" class="btn btn-outline-secondary {{ request()->anyFilled(['search', 'lokasi', 'kondisi']) ? '' : 'd-none' }}" title="Reset Filter">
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
                    <th>Gambar</th>
                    <th>ID Alat</th>
                    <th>Nama Alat</th>
                    <th>Jenis</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th>Dibuat Pada</th>
                    <th class="pe-3 pe-md-4 text-end">Action</th>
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
                            <img src="{{ $imgUrl }}" alt="{{ $item->nama_alat }}" class="rounded-3 border object-fit-cover" style="width: 56px; height: 42px; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                        </td>
                        <td><span class="badge bg-dark-subtle text-dark border rounded-pill px-3 py-1 fw-semibold">{{ $item->id_alat }}</span></td>
                        <td class="fw-semibold text-dark">{{ $item->nama_alat }}</td>
                        <td><span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-medium">{{ $item->jenis }}</span></td>
                        <td>
                            <span class="badge {{ $badgeClass }} rounded-pill px-3">
                                <i class="bi {{ $badgeIcon }} me-1"></i> {{ $item->kondisi }}
                            </span>
                        </td>
                        <td class="text-secondary small">{{ $item->lokasi }}</td>
                        <td class="text-muted small">{{ $item->created_at ? $item->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}</td>
                        <td class="pe-3 pe-md-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border text-primary" title="Detail" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-light border text-warning" title="Edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-light border text-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data peralatan lab yang sesuai pencarian.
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

<div class="modal fade" id="createEquipmentModal" tabindex="-1" aria-labelledby="createEquipmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.data_lab.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_modal" value="create">
                <div class="modal-header border-bottom px-4 py-3">
                    <h6 class="modal-title fw-bold text-dark" id="createEquipmentModalLabel">
                        <i class="bi bi-plus-circle text-primary me-1"></i> Tambah Data Peralatan Lab
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="create_id_alat" class="form-label small fw-semibold">ID Alat (Otomatis)</label>
                            <input type="text" id="create_id_alat" class="form-control bg-light fw-semibold text-primary" value="{{ $previewId }}" readonly>
                            <div class="form-text" style="font-size: 0.72rem;">Format dibuat otomatis saat disimpan.</div>
                        </div>
                        <div class="col-md-7">
                            <label for="create_nama_alat" class="form-label small fw-semibold">Nama Peralatan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_alat" id="create_nama_alat" class="form-control" placeholder="Masukkan nama perangkat..." value="{{ old('_modal') === 'create' ? old('nama_alat') : '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="create_jenis" class="form-label small fw-semibold">Jenis / Kategori <span class="text-danger">*</span></label>
                            <select name="jenis" id="create_jenis" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categoryOptions as $cat)
                                    <option value="{{ $cat }}" {{ (old('_modal') === 'create' && old('jenis') === $cat) ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="create_lokasi" class="form-label small fw-semibold">Lokasi Ruangan Lab <span class="text-danger">*</span></label>
                            <select name="lokasi" id="create_lokasi" class="form-select" required>
                                <option value="">Pilih Lokasi Lab</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->nama_lokasi }}" {{ (old('_modal') === 'create' && old('lokasi') === $loc->nama_lokasi) ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="create_kondisi" class="form-label small fw-semibold">Status Kondisi <span class="text-danger">*</span></label>
                            @php
                                $createKondisi = old('_modal') === 'create' ? old('kondisi', 'Baik') : 'Baik';
                            @endphp
                            <select name="kondisi" id="create_kondisi" class="form-select" required>
                                @foreach($conditionOptions as $val => $label)
                                    <option value="{{ $val }}" {{ $createKondisi === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="create_gambar" class="form-label small fw-semibold">Upload Foto Perangkat</label>
                            <input type="file" name="gambar" id="create_gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text" style="font-size: 0.75rem;">Format: JPG, JPEG, PNG, WEBP (Maks 2MB).</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modals-container">
    @foreach($equipments as $item)
        @php
            $modalImgUrl = $item->gambar
                ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('images/' . $item->gambar))
                : 'https://placehold.co/600x400/f8f9fa/0d6efd?text=No+Image';
            $modalBadgeClass = match($item->kondisi) {
                'Baik' => 'bg-success',
                'Perbaikan' => 'bg-warning text-dark',
                default => 'bg-danger',
            };
        @endphp

        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-bottom px-4 py-3">
                        <h6 class="modal-title fw-bold text-dark">
                            <i class="bi bi-info-circle text-primary me-1"></i> Detail Perangkat ({{ $item->id_alat }})
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-3 bg-light rounded-4 p-2 border">
                            <img src="{{ $modalImgUrl }}" alt="{{ $item->nama_alat }}" class="img-fluid rounded-3" style="max-height: 220px; object-fit: contain;">
                        </div>
                        <div class="small text-muted text-center mb-3">File Gambar: <code>{{ $item->gambar ?? '-' }}</code></div>
                        <ul class="list-group list-group-flush border rounded-3 small">
                            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">ID Alat</span><span class="fw-bold">{{ $item->id_alat }}</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Nama Alat</span><span class="fw-semibold text-end">{{ $item->nama_alat }}</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Kategori</span><span class="text-primary fw-semibold">{{ $item->jenis }}</span></li>
                            <li class="list-group-item d-flex justify-content-between align-items-center"><span class="text-muted">Kondisi</span><span class="badge {{ $modalBadgeClass }} rounded-pill px-3">{{ $item->kondisi }}</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Lokasi Lab</span><span class="fw-medium">{{ $item->lokasi }}</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Dibuat Pada</span><span>{{ $item->created_at ? $item->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}</span></li>
                        </ul>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('admin.data_lab.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_modal" value="edit_{{ $item->id }}">
                        <div class="modal-header border-bottom px-4 py-3">
                            <h6 class="modal-title fw-bold text-dark">
                                <i class="bi bi-pencil-square text-warning me-1"></i> Edit Data Alat ({{ $item->id_alat }})
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold">ID Alat</label>
                                    <input type="text" class="form-control bg-light fw-semibold text-secondary" value="{{ $item->id_alat }}" readonly>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label small fw-semibold">Nama Peralatan <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_alat" class="form-control" value="{{ old('_modal') === 'edit_' . $item->id ? old('nama_alat') : $item->nama_alat }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Jenis / Kategori <span class="text-danger">*</span></label>
                                    @php
                                        $selectedJenis = old('_modal') === 'edit_' . $item->id ? old('jenis') : $item->jenis;
                                    @endphp
                                    <select name="jenis" class="form-select" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categoryOptions as $cat)
                                            <option value="{{ $cat }}" {{ $selectedJenis === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                        @if($selectedJenis && !in_array($selectedJenis, $categoryOptions, true))
                                            <option value="{{ $selectedJenis }}" selected>{{ $selectedJenis }}</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Lokasi Ruangan Lab <span class="text-danger">*</span></label>
                                    <select name="lokasi" class="form-select" required>
                                        @foreach($locations as $loc)
                                            @php
                                                $selectedLokasi = old('_modal') === 'edit_' . $item->id ? old('lokasi') : $item->lokasi;
                                            @endphp
                                            <option value="{{ $loc->nama_lokasi }}" {{ $selectedLokasi === $loc->nama_lokasi ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Status Kondisi <span class="text-danger">*</span></label>
                                    @php
                                        $selectedKondisi = old('_modal') === 'edit_' . $item->id ? old('kondisi') : $item->kondisi;
                                    @endphp
                                    <select name="kondisi" class="form-select" required>
                                        @foreach($conditionOptions as $val => $label)
                                            <option value="{{ $val }}" {{ $selectedKondisi === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Ganti Foto Perangkat (Opsional)</label>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="{{ $modalImgUrl }}" alt="{{ $item->nama_alat }}" class="rounded-3 border object-fit-cover" style="width: 64px; height: 48px;">
                                        <div class="small text-muted">File saat ini: <code>{{ $item->gambar ?? '-' }}</code></div>
                                    </div>
                                    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                    <div class="form-text" style="font-size: 0.75rem;">Biarkan kosong jika tidak ingin mengganti gambar.</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top px-4 py-3">
                            <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium">
                                <i class="bi bi-check-lg me-1"></i> Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow rounded-4">
                    <form action="{{ route('admin.data_lab.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body p-4 text-center">
                            <div class="bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                                <i class="bi bi-trash fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Hapus Data Alat?</h6>
                            <p class="text-secondary small mb-3">Perangkat <strong>{{ $item->id_alat }}</strong> ({{ $item->nama_alat }}) beserta file fotonya akan dihapus permanen.</p>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-light border rounded-pill px-3 w-100" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger rounded-pill px-3 w-100 fw-medium">Hapus</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('live-filter-form');
    const searchInput = document.getElementById('search');
    const lokasiSelect = document.getElementById('lokasi');
    const kondisiSelect = document.getElementById('kondisi');
    const resetBtn = document.getElementById('reset-filter-btn');
    const searchIcon = document.getElementById('search-icon');
    const searchSpinner = document.getElementById('search-spinner');
    const previewPdfBtn = document.getElementById('preview-pdf-btn');
    const tableWrapper = document.getElementById('table-wrapper');
    const modalsContainer = document.getElementById('modals-container');
    const baseUrl = "{{ route('admin.data_lab') }}";
    const pdfBaseUrl = "{{ route('admin.pdf') }}";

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
        const hasFilter = params.has('search') || params.has('lokasi') || params.has('kondisi');
        resetBtn.classList.toggle('d-none', !hasFilter);

        const pdfParams = new URLSearchParams(params.toString());
        pdfParams.delete('page');
        const pdfQuery = pdfParams.toString();
        previewPdfBtn.href = pdfQuery ? `${pdfBaseUrl}?${pdfQuery}` : pdfBaseUrl;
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
        triggerLiveFilter();
    });

    kondisiSelect.addEventListener('change', function () {
        triggerLiveFilter();
    });

    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        lokasiSelect.value = '';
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
        let targetId = null;

        if (modalName === 'create') {
            targetId = 'createEquipmentModal';
        } else if (modalName && modalName.startsWith('edit_')) {
            targetId = 'editModal' + modalName.replace('edit_', '');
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