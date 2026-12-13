@extends('layouts.app')

@section('title', $equipment->nama_alat . ' - Detail Peralatan Lab')

@section('content')
<style>
    .detail-hero-img {
        max-height: 220px;
        object-fit: contain;
    }
    .detail-hero-badge {
        font-size: 0.72rem;
        padding: 0.35rem 0.65rem;
    }
    .related-card-img {
        height: 115px;
    }
    .related-badge {
        font-size: 0.65rem;
        padding: 0.25rem 0.5rem;
    }
    .related-title {
        font-size: 0.82rem;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.2rem;
    }
    @media (min-width: 768px) {
        .detail-hero-img {
            max-height: 420px;
        }
        .detail-hero-badge {
            font-size: 0.9rem;
            padding: 0.5rem 0.9rem;
        }
        .related-card-img {
            height: 180px;
        }
        .related-badge {
            font-size: 0.75rem;
            padding: 0.4rem 0.75rem;
        }
        .related-title {
            font-size: 1rem;
            min-height: auto;
        }
    }
</style>

<section class="bg-white border-bottom py-3 py-md-4">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('katalog') }}" class="text-decoration-none">Katalog Alat</a></li>
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">{{ $equipment->id_alat }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 gap-md-3">
            <div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 px-md-3 py-1 py-md-2 mb-2 fw-semibold small">{{ $equipment->jenis }}</span>
                <h1 class="h4 fs-md-2 fw-bold text-dark mb-0">{{ $equipment->nama_alat }}</h1>
            </div>
            <div>
                <a href="{{ route('katalog') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-3 py-md-5 bg-light">
    <div class="container">
        <div class="row g-3 g-md-4 align-items-start">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="position-relative p-2 p-md-3 text-center bg-white">
                        <img src="{{ str_starts_with($equipment->gambar, 'http') ? $equipment->gambar : asset('images/' . $equipment->gambar) }}" class="img-fluid w-100 d-block mx-auto detail-hero-img" alt="{{ $equipment->nama_alat }}">
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 m-md-3 rounded-pill detail-hero-badge">{{ $equipment->id_alat }}</span>
                        @php
                            $badgeClass = match($equipment->kondisi) {
                                'Baik' => 'bg-success',
                                'Perbaikan' => 'bg-warning text-dark',
                                default => 'bg-danger',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} position-absolute top-0 end-0 m-2 m-md-3 rounded-pill detail-hero-badge">{{ $equipment->kondisi }}</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 mb-2 mb-md-4">
                    <div class="card-body p-3 p-md-4">
                        <h5 class="fw-bold text-dark fs-6 fs-md-5 mb-1">Informasi & Spesifikasi Aset</h5>
                        <p class="text-secondary small mb-3 mb-md-4">Detail pencatatan perangkat pada sistem inventaris laboratorium.</p>

                        <ul class="list-group list-group-flush border rounded-3 mb-3 mb-md-4 small">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 py-md-3 px-3">
                                <span class="text-muted"><i class="bi bi-upc-scan text-primary me-2"></i>Kode ID Alat</span>
                                <span class="fw-bold text-dark text-end ms-2">{{ $equipment->id_alat }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 py-md-3 px-3">
                                <span class="text-muted"><i class="bi bi-tag text-primary me-2"></i>Kategori Jenis</span>
                                <a href="{{ route('katalog', ['jenis' => $equipment->jenis]) }}" class="fw-semibold text-primary text-decoration-none text-end ms-2">{{ $equipment->jenis }}</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 py-md-3 px-3">
                                <span class="text-muted"><i class="bi bi-shield-check text-primary me-2"></i>Status Kondisi</span>
                                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-1">{{ $equipment->kondisi }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 py-md-3 px-3">
                                <span class="text-muted"><i class="bi bi-geo-alt text-primary me-2"></i>Lokasi Ruangan</span>
                                <a href="{{ route('katalog', ['lokasi' => $equipment->lokasi]) }}" class="fw-semibold text-dark text-decoration-none text-end ms-2">{{ $equipment->lokasi }}</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 py-md-3 px-3">
                                <span class="text-muted"><i class="bi bi-building text-primary me-2"></i>Gedung & Lantai</span>
                                <span class="fw-semibold text-dark text-end ms-2">{{ $locationDetail->lantai_gedung ?? '-' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 py-md-3 px-3">
                                <span class="text-muted"><i class="bi bi-calendar-check text-primary me-2"></i>Terakhir Dicek</span>
                                <span class="fw-semibold text-dark text-end ms-2">{{ $equipment->terakhir_pengecekan ? $equipment->terakhir_pengecekan->format('d M Y') : '-' }}</span>
                            </li>
                        </ul>

                        @if($equipment->kondisi === 'Baik')
                            <div class="alert alert-primary border-0 rounded-3 small mb-0 p-2 p-md-3 d-flex align-items-start gap-2">
                                <i class="bi bi-info-circle-fill fs-6 mt-1"></i>
                                <div>Perangkat ini berstatus <strong>Baik</strong> dan siap digunakan. Silakan konfirmasi kepada petugas lab di <strong>{{ $equipment->lokasi }}</strong> sebelum praktikum.</div>
                            </div>
                        @elseif($equipment->kondisi === 'Perbaikan')
                            <div class="alert alert-warning border-0 rounded-3 small mb-0 p-2 p-md-3 d-flex align-items-start gap-2">
                                <i class="bi bi-tools fs-6 mt-1"></i>
                                <div>Perangkat ini sedang dalam tahap <strong>Perbaikan</strong>. Silakan cari unit cadangan pada kategori sejenis atau hubungi laboran.</div>
                            </div>
                        @else
                            <div class="alert alert-danger border-0 rounded-3 small mb-0 p-2 p-md-3 d-flex align-items-start gap-2">
                                <i class="bi bi-exclamation-triangle-fill fs-6 mt-1"></i>
                                <div>Perangkat ini berstatus <strong>Rusak</strong> dan sementara tidak dapat digunakan untuk kegiatan praktikum.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if($relatedEquipments->isNotEmpty())
            <div class="mt-4 mt-md-5 pt-3 pt-md-4 border-top">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3 mb-md-4">
                    <div>
                        <h4 class="fw-bold text-dark fs-5 fs-md-4 mb-1">Peralatan Sejenis Lainnya</h4>
                        <p class="text-secondary small mb-0">Perangkat lain dalam kategori {{ $equipment->jenis }}.</p>
                    </div>
                    <a href="{{ route('katalog', ['jenis' => $equipment->jenis]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-medium flex-shrink-0">
                        Semua
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="row row-cols-2 row-cols-md-3 g-2 g-sm-3 g-md-4">
                    @foreach($relatedEquipments as $rel)
                        <div class="col">
                            <div class="card border-0 shadow-sm rounded-3 rounded-md-4 h-100 overflow-hidden">
                                <div class="position-relative bg-white">
                                    <img src="{{ str_starts_with($rel->gambar, 'http') ? $rel->gambar : asset('images/' . $rel->gambar) }}" class="card-img-top object-fit-cover related-card-img" alt="{{ $rel->nama_alat }}">
                                    <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 m-md-3 rounded-pill related-badge text-truncate" style="max-width: 75%;">{{ $rel->id_alat }}</span>
                                </div>
                                <div class="card-body p-2 p-sm-3 p-md-4 d-flex flex-column">
                                    <h6 class="fw-bold text-dark mb-1 mb-md-2 related-title">{{ $rel->nama_alat }}</h6>
                                    <div class="text-secondary mb-2 mb-md-3 text-truncate" style="font-size: 0.72rem;">
                                        <i class="bi bi-geo-alt-fill text-primary me-1"></i> {{ $rel->lokasi }}
                                    </div>
                                    <a href="{{ route('katalog.detail', $rel->id_alat) }}" class="btn btn-outline-primary btn-sm rounded-pill mt-auto w-100 fw-medium" style="font-size: 0.75rem;">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection