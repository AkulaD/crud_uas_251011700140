@extends('admin.layouts.app')

@section('title', 'Dashboard Overview - Lab SMKN 6')
@section('page-title', 'Dashboard Overview')

@section('content')
@php
    $roomsData = $roomSummaries ?? collect();
    $categoriesData = $categorySummaries ?? collect();
    $attentionData = $attentionEquipments ?? collect();
@endphp

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-1">Dashboard Inventaris Lab SMKN 6</h5>
        <p class="text-secondary small mb-0">Ringkasan jumlah perangkat, kondisi ruangan, dan aktivitas pembaruan data terbaru.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.data_lab') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-medium shadow-sm">
            <i class="bi bi-cpu me-1"></i> Data Alat Lab
        </a>
        <a href="{{ route('admin.cek_kondisi') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-2 fw-medium">
            <i class="bi bi-clipboard2-check me-1"></i> Cek Kondisi
        </a>
        <a href="{{ route('admin.pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-medium">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF
        </a>
    </div>
</div>

<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                    <span class="text-muted small fw-semibold text-truncate">Total Alat</span>
                    <span class="bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px;">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $stats['total'] }}</h3>
                <span class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Registered items</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                    <span class="text-muted small fw-semibold text-truncate">Kondisi Baik</span>
                    <span class="bg-success-subtle text-success rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px;">
                        <i class="bi bi-check-circle"></i>
                    </span>
                </div>
                <h3 class="fw-bold text-success mb-0">{{ $stats['good'] }}</h3>
                <span class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Ready to use</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                    <span class="text-muted small fw-semibold text-truncate">Perbaikan</span>
                    <span class="bg-warning-subtle text-warning rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px;">
                        <i class="bi bi-wrench-adjustable"></i>
                    </span>
                </div>
                <h3 class="fw-bold text-warning mb-0">{{ $stats['maintenance'] }}</h3>
                <span class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Maintenance</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                    <span class="text-muted small fw-semibold text-truncate">Rusak</span>
                    <span class="bg-danger-subtle text-danger rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>
                </div>
                <h3 class="fw-bold text-danger mb-0">{{ $stats['broken'] }}</h3>
                <span class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Out of order</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                    <span class="text-muted small fw-semibold text-truncate">Lokasi Lab</span>
                    <span class="bg-info-subtle text-info rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px;">
                        <i class="bi bi-geo-alt"></i>
                    </span>
                </div>
                <h3 class="fw-bold text-primary mb-0">{{ $stats['locations'] }}</h3>
                <span class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Active rooms</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                    <span class="text-muted small fw-semibold text-truncate">Total User</span>
                    <span class="bg-secondary-subtle text-secondary rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px;">
                        <i class="bi bi-people"></i>
                    </span>
                </div>
                <h3 class="fw-bold text-dark mb-0">{{ $stats['users'] }}</h3>
                <span class="text-muted d-block text-truncate" style="font-size: 0.75rem;">Admin & laboran</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-building text-primary me-1"></i> Ringkasan Ruangan Lab
                    </h6>
                    <small class="text-muted">Jumlah unit perangkat di setiap laboratorium</small>
                </div>
                <a href="{{ route('admin.lokasi') }}" class="btn btn-light border btn-sm rounded-pill px-3 text-secondary">
                    Kelola Lokasi
                </a>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column gap-2">
                    @forelse($roomsData as $room)
                        <div class="p-3 rounded-4 bg-light border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                    <i class="bi bi-door-open fs-5"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold text-dark small text-truncate">{{ $room['nama_lokasi'] }}</div>
                                    <div class="text-muted text-truncate" style="font-size: 0.75rem;">{{ $room['lantai_gedung'] ?? 'Gedung Laboratorium SMKN 6' }}</div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                    Baik: {{ $room['good'] }}
                                </span>
                                @if($room['maintenance'] > 0)
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                        Perbaikan: {{ $room['maintenance'] }}
                                    </span>
                                @endif
                                @if($room['broken'] > 0)
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                        Rusak: {{ $room['broken'] }}
                                    </span>
                                @endif
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold">
                                    {{ $room['total'] }} Unit
                                </span>
                                <a href="{{ route('admin.cek_kondisi', ['lokasi' => $room['nama_lokasi']]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-0" style="font-size: 0.75rem;">
                                    Cek
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">Belum ada data ruangan laboratorium.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5 d-flex flex-column gap-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="bi bi-tags text-primary me-1"></i> Kategori Perangkat
                </h6>
                <small class="text-muted">Sebaran jenis aset yang terdaftar</small>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column gap-2">
                    @forelse($categoriesData as $cat)
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 rounded-3 bg-light border">
                            <span class="small fw-medium text-dark text-truncate me-2">{{ $cat['jenis'] }}</span>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 flex-shrink-0">{{ $cat['total'] }} Unit</span>
                        </div>
                    @empty
                        <div class="text-muted small text-center py-2">Belum ada kategori perangkat tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 flex-grow-1">
            <div class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-tools text-warning me-1"></i> Perlu Tindak Lanjut
                    </h6>
                    <small class="text-muted">Alat berstatus Perbaikan atau Rusak</small>
                </div>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1">
                    {{ $stats['maintenance'] + $stats['broken'] }} Unit
                </span>
            </div>
            <div class="card-body p-3 p-md-4">
                @forelse($attentionData as $alertItem)
                    @php
                        $alertBadge = $alertItem->kondisi === 'Perbaikan' ? 'bg-warning text-dark' : 'bg-danger';
                    @endphp
                    <div class="p-3 rounded-4 border bg-light {{ !$loop->last ? 'mb-2' : '' }}">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span class="fw-semibold text-dark small text-truncate">{{ $alertItem->nama_alat }}</span>
                            <span class="badge {{ $alertBadge }} rounded-pill px-2 py-1 flex-shrink-0" style="font-size: 0.72rem;">{{ $alertItem->kondisi }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span class="text-muted text-truncate" style="font-size: 0.75rem;">
                                {{ $alertItem->id_alat }} &bull; {{ $alertItem->lokasi }}
                            </span>
                            <a href="{{ route('admin.cek_kondisi', ['lokasi' => $alertItem->lokasi, 'search' => $alertItem->id_alat]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-0 flex-shrink-0" style="font-size: 0.75rem;">
                                Periksa
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3">
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> Semua perangkat dalam kondisi baik
                        </span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <div>
            <h6 class="fw-bold text-dark mb-1">
                <i class="bi bi-clock-history text-primary me-1"></i> Update Alat Lab Terbaru
            </h6>
            <small class="text-muted d-block">5 perangkat terakhir yang masuk atau diperbarui datanya</small>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('admin.data_lab') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-medium">
                Kelola Data Alat
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle text-nowrap mb-0">
            <thead class="table-light small text-secondary">
                <tr>
                    <th class="ps-3 ps-md-4">ID Alat</th>
                    <th>Nama Perangkat</th>
                    <th>Kategori</th>
                    <th>Lokasi Lab</th>
                    <th>Status</th>
                    <th class="pe-3 pe-md-4">Last Check</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestEquipments as $item)
                    <tr>
                        <td class="ps-3 ps-md-4 fw-semibold text-dark">{{ $item->id_alat }}</td>
                        <td>{{ $item->nama_alat }}</td>
                        <td><span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-medium">{{ $item->jenis }}</span></td>
                        <td class="text-secondary small">{{ $item->lokasi }}</td>
                        <td>
                            @php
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
                            <span class="badge {{ $badgeClass }} rounded-pill px-3">
                                <i class="bi {{ $badgeIcon }} me-1"></i> {{ $item->kondisi }}
                            </span>
                        </td>
                        <td class="pe-3 pe-md-4 text-muted small">{{ $item->terakhir_pengecekan ? $item->terakhir_pengecekan->format('d M Y') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data peralatan lab yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection