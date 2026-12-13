@extends('layouts.app')

@section('title', 'Katalog Peralatan - Inventaris Peralatan Lab')

@section('content')
<style>
    .katalog-card-img {
        height: 125px;
    }
    .katalog-badge {
        font-size: 0.65rem;
        padding: 0.3rem 0.55rem;
    }
    .katalog-category {
        font-size: 0.7rem;
    }
    .katalog-title {
        font-size: 0.85rem;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.3rem;
    }
    .katalog-meta {
        font-size: 0.72rem;
    }
    .katalog-detail-btn {
        font-size: 0.75rem;
        padding: 0.35rem 0.6rem;
    }
    @media (min-width: 768px) {
        .katalog-card-img {
            height: 200px;
        }
        .katalog-badge {
            font-size: 0.78rem;
            padding: 0.45rem 0.8rem;
        }
        .katalog-category {
            font-size: 0.85rem;
        }
        .katalog-title {
            font-size: 1.125rem;
            min-height: auto;
        }
        .katalog-meta {
            font-size: 0.85rem;
        }
        .katalog-detail-btn {
            font-size: 0.875rem;
            padding: 0.45rem 0.9rem;
        }
    }
</style>

<section class="bg-white border-bottom py-3 py-md-4">
    <div class="container py-1 py-md-2">
        <div class="row align-items-center g-2 g-md-3">
            <div class="col-lg-8">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 px-md-3 py-1 py-md-2 mb-2 fw-semibold small">
                    <i class="bi bi-grid-fill me-1"></i> Katalog Inventaris
                </span>
                <h1 class="h4 fs-md-2 fw-bold text-dark mb-1">Daftar Peralatan Laboratorium</h1>
                <p class="text-secondary small mb-0">Cari perangkat praktikum berdasarkan nama alat, kode ID, jenis kategori, atau ruangan laboratorium.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-inline-flex align-items-center bg-light border rounded-4 px-3 py-2 px-md-4 py-md-3">
                    <i class="bi bi-box-seam fs-4 fs-md-3 text-primary me-2 me-md-3"></i>
                    <div class="text-start">
                        <div class="text-muted fw-semibold" style="font-size: 0.72rem;">Total Ditampilkan</div>
                        <div class="h6 fw-bold text-dark mb-0" id="total-displayed">{{ $equipments->total() }} Perangkat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-3 py-md-4 bg-light">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4" id="katalog-filter-card">
            <div class="card-body p-3 p-md-4">
                <form action="{{ route('katalog') }}" method="GET" id="katalog-filter-form">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 mb-md-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px;">
                                <i class="bi bi-sliders2 small"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold text-dark mb-0 small">Pencarian & Filter Perangkat</h6>
                                <span class="text-muted d-none d-sm-inline" style="font-size: 0.75rem;">Hasil diperbarui otomatis saat mengetik atau memilih filter</span>
                            </div>
                        </div>
                        <div id="reset-container">
                            @if(request()->anyFilled(['search', 'lokasi', 'jenis', 'kondisi']))
                                <a href="{{ route('katalog') }}" class="btn btn-light border rounded-pill px-2 px-md-3 py-1 fw-medium text-secondary" style="font-size: 0.75rem;">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="mb-2 mb-md-3">
                        <div class="input-group rounded-3 overflow-hidden border bg-light">
                            <span class="input-group-text bg-light border-0 text-primary ps-3">
                                <i class="bi bi-search" id="search-icon"></i>
                                <span class="spinner-border spinner-border-sm text-primary d-none" id="search-spinner" role="status" aria-hidden="true"></span>
                            </span>
                            <input type="text" name="search" id="search" class="form-control bg-light border-0 shadow-none ps-2 small" placeholder="Ketik nama alat, kode ID, jenis, atau lokasi..." value="{{ request('search') }}" autocomplete="off">
                            <button type="button" class="btn bg-light border-0 text-muted pe-3 {{ request('search') ? '' : 'd-none' }}" id="clear-search" title="Hapus Kata Kunci">
                                <i class="bi bi-x-lg small"></i>
                            </button>
                        </div>
                    </div>

                    <div class="row g-2 g-md-3">
                        <div class="col-6 col-md-4">
                            <label for="lokasi" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.75rem;">
                                <i class="bi bi-geo-alt text-primary me-1"></i> Lokasi
                            </label>
                            <select name="lokasi" id="lokasi" class="form-select form-select-sm bg-light border rounded-3 py-2">
                                <option value="">Semua Ruangan</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->nama_lokasi }}" {{ request('lokasi') === $loc->nama_lokasi ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="jenis" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.75rem;">
                                <i class="bi bi-tag text-primary me-1"></i> Jenis Alat
                            </label>
                            <select name="jenis" id="jenis" class="form-select form-select-sm bg-light border rounded-3 py-2">
                                <option value="">Semua Jenis</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ request('jenis') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="kondisi" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.75rem;">
                                <i class="bi bi-shield-check text-primary me-1"></i> Status Kondisi
                            </label>
                            <select name="kondisi" id="kondisi" class="form-select form-select-sm bg-light border rounded-3 py-2">
                                <option value="">Semua Kondisi</option>
                                <option value="Baik" {{ request('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Perbaikan" {{ request('kondisi') === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                <option value="Rusak" {{ request('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div id="katalog-results" style="transition: opacity 0.2s ease;">
            <div class="row row-cols-2 row-cols-md-2 row-cols-lg-3 g-2 g-sm-3 g-lg-4">
                @forelse($equipments as $item)
                    <div class="col">
                        <div class="card border-0 shadow-sm rounded-3 rounded-md-4 h-100 overflow-hidden">
                            <div class="position-relative bg-white">
                                <img src="{{ str_starts_with($item->gambar, 'http') ? $item->gambar : asset('images/' . $item->gambar) }}" class="card-img-top object-fit-cover katalog-card-img" alt="{{ $item->nama_alat }}">
                                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 m-md-3 rounded-pill katalog-badge text-truncate" style="max-width: 58%;">{{ $item->id_alat }}</span>
                                @php
                                    $badgeClass = match($item->kondisi) {
                                        'Baik' => 'bg-success',
                                        'Perbaikan' => 'bg-warning text-dark',
                                        default => 'bg-danger',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} position-absolute top-0 end-0 m-2 m-md-3 rounded-pill katalog-badge">{{ $item->kondisi }}</span>
                            </div>
                            <div class="card-body p-2 p-sm-3 p-md-4 d-flex flex-column">
                                <span class="text-primary fw-semibold d-block text-truncate mb-1 katalog-category">{{ $item->jenis }}</span>
                                <h5 class="card-title fw-bold text-dark mb-2 mb-md-3 katalog-title">{{ $item->nama_alat }}</h5>

                                <div class="mt-auto">
                                    <div class="d-flex align-items-center text-secondary mb-1 katalog-meta">
                                        <i class="bi bi-geo-alt-fill text-primary me-1 me-md-2 flex-shrink-0"></i>
                                        <span class="text-truncate">{{ $item->lokasi }}</span>
                                    </div>
                                    <div class="d-flex align-items-center text-muted mb-2 mb-md-3 katalog-meta">
                                        <i class="bi bi-calendar-check text-primary me-1 me-md-2 flex-shrink-0"></i>
                                        <span class="text-truncate">{{ $item->terakhir_pengecekan ? $item->terakhir_pengecekan->format('d M Y') : '-' }}</span>
                                    </div>
                                    <a href="{{ route('katalog.detail', $item->id_alat) }}" class="btn btn-outline-primary rounded-pill w-100 fw-medium katalog-detail-btn">
                                        <i class="bi bi-eye me-1"></i> Detail Alat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center">
                            <div class="text-primary mb-2 mb-md-3">
                                <i class="bi bi-search fs-2 fs-md-1"></i>
                            </div>
                            <h5 class="fw-bold text-dark fs-6 fs-md-5">Peralatan Tidak Ditemukan</h5>
                            <p class="text-secondary small mb-3">Tidak ada data peralatan yang sesuai dengan kata kunci atau filter yang dipilih.</p>
                            <div>
                                <a href="{{ route('katalog') }}" class="btn btn-primary btn-sm rounded-pill px-4">Tampilkan Semua Alat</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($equipments->hasPages())
                <div class="mt-4 mt-md-5 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 gap-md-3">
                    <div class="text-muted small text-center text-md-start">Menampilkan {{ $equipments->firstItem() }} sampai {{ $equipments->lastItem() }} dari total {{ $equipments->total() }} peralatan</div>
                    <div>{{ $equipments->links() }}</div>
                </div>
            @endif
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('katalog-filter-form');
    const searchInput = document.getElementById('search');
    const clearSearchBtn = document.getElementById('clear-search');
    const lokasiSelect = document.getElementById('lokasi');
    const jenisSelect = document.getElementById('jenis');
    const kondisiSelect = document.getElementById('kondisi');
    const resultsContainer = document.getElementById('katalog-results');
    const totalDisplayed = document.getElementById('total-displayed');
    const resetContainer = document.getElementById('reset-container');
    const searchIcon = document.getElementById('search-icon');
    const searchSpinner = document.getElementById('search-spinner');
    const filterCard = document.getElementById('katalog-filter-card');

    let debounceTimer = null;
    let activeController = null;

    const toggleClearButton = () => {
        if (searchInput.value.trim().length > 0) {
            clearSearchBtn.classList.remove('d-none');
        } else {
            clearSearchBtn.classList.add('d-none');
        }
    };

    const setLoading = (isLoading) => {
        if (isLoading) {
            resultsContainer.classList.add('opacity-50');
            searchIcon.classList.add('d-none');
            searchSpinner.classList.remove('d-none');
        } else {
            resultsContainer.classList.remove('opacity-50');
            searchIcon.classList.remove('d-none');
            searchSpinner.classList.add('d-none');
        }
    };

    const buildFilterUrl = () => {
        const url = new URL(filterForm.action, window.location.origin);
        const formData = new FormData(filterForm);

        for (const [key, value] of formData.entries()) {
            if (value.trim() !== '') {
                url.searchParams.set(key, value.trim());
            }
        }

        return url.toString();
    };

    const syncFormFromUrl = (urlString) => {
        const url = new URL(urlString, window.location.origin);
        searchInput.value = url.searchParams.get('search') || '';
        lokasiSelect.value = url.searchParams.get('lokasi') || '';
        jenisSelect.value = url.searchParams.get('jenis') || '';
        kondisiSelect.value = url.searchParams.get('kondisi') || '';
        toggleClearButton();
    };

    const fetchResults = async (url, pushHistory = true) => {
        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();
        setLoading(true);

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: activeController.signal
            });

            if (!response.ok) {
                throw new Error('Gagal memuat data katalog');
            }

            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newResults = doc.getElementById('katalog-results');
            const newTotal = doc.getElementById('total-displayed');
            const newReset = doc.getElementById('reset-container');

            if (newResults) {
                resultsContainer.innerHTML = newResults.innerHTML;
            }
            if (newTotal) {
                totalDisplayed.textContent = newTotal.textContent;
            }
            if (newReset) {
                resetContainer.innerHTML = newReset.innerHTML;
            }

            if (pushHistory) {
                window.history.pushState({}, '', url);
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.href = url;
            }
        } finally {
            setLoading(false);
        }
    };

    searchInput.addEventListener('input', function () {
        toggleClearButton();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetchResults(buildFilterUrl());
        }, 300);
    });

    clearSearchBtn.addEventListener('click', function () {
        searchInput.value = '';
        toggleClearButton();
        searchInput.focus();
        fetchResults(buildFilterUrl());
    });

    [lokasiSelect, jenisSelect, kondisiSelect].forEach((select) => {
        select.addEventListener('change', function () {
            fetchResults(buildFilterUrl());
        });
    });

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchResults(buildFilterUrl());
    });

    resetContainer.addEventListener('click', function (e) {
        const resetBtn = e.target.closest('a');
        if (!resetBtn) {
            return;
        }
        e.preventDefault();
        searchInput.value = '';
        lokasiSelect.value = '';
        jenisSelect.value = '';
        kondisiSelect.value = '';
        toggleClearButton();
        fetchResults(resetBtn.href);
    });

    resultsContainer.addEventListener('click', function (e) {
        const pageLink = e.target.closest('.pagination a');
        if (!pageLink) {
            return;
        }
        e.preventDefault();
        fetchResults(pageLink.href).then(() => {
            if (filterCard) {
                filterCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    window.addEventListener('popstate', function () {
        syncFormFromUrl(window.location.href);
        fetchResults(window.location.href, false);
    });

    toggleClearButton();
});
</script>
@endsection