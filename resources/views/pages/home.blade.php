@extends('layouts.app')

@section('title', 'Beranda - Inventaris Peralatan Lab')

@section('content')
<section class="bg-white border-bottom py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-check-circle-fill me-1"></i> Sistem Informasi Inventaris Laboratorium SMKN
                </span>
                <h1 class="display-5 fw-bold text-dark mb-3">Pantau Ketersediaan dan Kondisi Peralatan Lab Secara Cepat</h1>
                <p class="lead text-secondary mb-4">Portal informasi terpadu bagi guru untuk mengecek spesifikasi, lokasi penyimpanan, serta status kelayakan perangkat praktikum dan laboratorium.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('katalog') }}" class="btn btn-primary btn-lg rounded-pill px-4 fw-medium">
                        <i class="bi bi-search me-2"></i> Jelajahi Katalog Alat
                    </a>
                    <a href="{{ route('panduan') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-medium">
                        <i class="bi bi-book me-2"></i> Baca Panduan
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 bg-light p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-3 p-3 me-3">
                            <i class="bi bi-hdd-network fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Data Terpusat & Terstruktur</h5>
                            <p class="text-muted small mb-0">Pemantauan aset laboratorium secara berkala</p>
                        </div>
                    </div>
                    <hr class="text-muted">
                    <ul class="list-unstyled mb-0 d-grid gap-2 text-secondary small">
                        <li><i class="bi bi-check2-circle text-primary me-2"></i> Pengecekan kode ID alat dan kategori perangkat</li>
                        <li><i class="bi bi-check2-circle text-primary me-2"></i> Informasi status kondisi fisik siap pakai atau perbaikan</li>
                        <li><i class="bi bi-check2-circle text-primary me-2"></i> Pemetaan lokasi ruangan laboratorium secara akurat</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-3 mb-5">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Total Peralatan</span>
                            <i class="bi bi-box-seam fs-4 text-primary"></i>
                        </div>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] }}</h2>
                        <span class="text-muted small">Unit terdaftar</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Kondisi Baik</span>
                            <i class="bi bi-shield-check fs-4 text-primary"></i>
                        </div>
                        <h2 class="fw-bold text-primary mb-0">{{ $stats['good'] }}</h2>
                        <span class="text-muted small">Siap digunakan</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Perlu Perbaikan</span>
                            <i class="bi bi-tools fs-4 text-warning"></i>
                        </div>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['maintenance'] }}</h2>
                        <span class="text-muted small">Dalam pemeliharaan</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Lokasi Ruangan</span>
                            <i class="bi bi-geo-alt fs-4 text-primary"></i>
                        </div>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['locations'] }}</h2>
                        <span class="text-muted small">Laboratorium aktif</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Peralatan Lab Terbaru</h2>
                <p class="text-secondary mb-0">Daftar perangkat laboratorium yang baru saja didata atau diperbarui statusnya.</p>
            </div>
            <a href="{{ route('katalog') }}" class="btn btn-outline-primary rounded-pill px-4 mt-3 mt-md-0 fw-medium">
                Lihat Semua Katalog
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($latestEquipments as $item)
                <div class="col">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="position-relative">
                            <img src="{{ str_starts_with($item->gambar, 'http') ? $item->gambar : asset('images/' . $item->gambar) }}" class="card-img-top object-fit-cover" alt="{{ $item->nama_alat }}" style="height: 200px;">
                            <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">{{ $item->id_alat }}</span>
                            @php
                                $badgeClass = match($item->kondisi) {
                                    'Baik' => 'bg-success',
                                    'Perbaikan' => 'bg-warning text-dark',
                                    default => 'bg-danger',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">{{ $item->kondisi }}</span>
                        </div>
                        <div class="card-body p-4">
                            <span class="text-primary small fw-semibold d-block mb-1">{{ $item->jenis }}</span>
                            <h5 class="card-title fw-bold text-dark mb-3">{{ $item->nama_alat }}</h5>
                            <div class="d-flex align-items-center text-secondary small mb-1">
                                <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                <span>{{ $item->lokasi }}</span>
                            </div>
                            <div class="d-flex align-items-center text-muted small">
                                <i class="bi bi-calendar-check text-primary me-2"></i>
                                <span>Dicek: {{ $item->terakhir_pengecekan ? $item->terakhir_pengecekan->format('d M Y') : '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center rounded-4 py-4">Belum ada data peralatan laboratorium yang tercatat.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h3 class="fw-bold text-dark mb-1">Kategori Jenis Peralatan</h3>
                <p class="text-secondary mb-4">Pengelompokan perangkat berdasarkan fungsi dan bidang praktikum.</p>
                <div class="row g-3">
                    @foreach($categories as $category)
                        <div class="col-sm-6">
                            <div class="p-3 border rounded-4 d-flex align-items-center gap-3 h-100">
                                <div class="bg-primary-subtle text-primary rounded-3 p-3">
                                    <i class="bi {{ $category['icon'] }} fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $category['name'] }}</h6>
                                    <span class="text-muted small">{{ $category['count'] }} Perangkat</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-6">
                <h3 class="fw-bold text-dark mb-1">Distribusi Lokasi Laboratorium</h3>
                <p class="text-secondary mb-4">Daftar ruangan penyimpanan perangkat keras dan instrumen praktikum.</p>
                <div class="list-group list-group-flush border rounded-4 overflow-hidden">
                    @foreach($locations as $location)
                        <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold text-dark mb-1">
                                    <i class="bi bi-building text-primary me-2"></i>{{ $location->nama_lokasi }}
                                </h6>
                                <span class="text-muted small">{{ $location->lantai_gedung ?? '-' }}</span>
                            </div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">{{ $location->equipments_count }} Alat</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-75 mx-auto mb-5">
            <h3 class="fw-bold text-dark mb-2">Alur Pengecekan Peralatan Sebelum Praktikum</h3>
            <p class="text-secondary mb-0">Ikuti tiga langkah mudah berikut untuk memastikan kesiapan perangkat laboratorium.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3 fw-bold fs-5" style="width: 48px; height: 48px;">1</div>
                    <h5 class="fw-bold text-dark">Cari Perangkat</h5>
                    <p class="text-secondary small mb-0">Buka halaman Katalog Alat dan gunakan kolom pencarian berdasarkan nama, jenis, atau kode ID alat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3 fw-bold fs-5" style="width: 48px; height: 48px;">2</div>
                    <h5 class="fw-bold text-dark">Cek Kondisi & Lokasi</h5>
                    <p class="text-secondary small mb-0">Pastikan status kondisi perangkat berlabel Baik dan catat ruangan laboratorium tempat alat berada.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3 fw-bold fs-5" style="width: 48px; height: 48px;">3</div>
                    <h5 class="fw-bold text-dark">Konfirmasi ke Laboran</h5>
                    <p class="text-secondary small mb-0">Kunjungi ruangan terkait sesuai jadwal praktikum dan patuhi tata tertib penggunaan pada halaman Panduan.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection