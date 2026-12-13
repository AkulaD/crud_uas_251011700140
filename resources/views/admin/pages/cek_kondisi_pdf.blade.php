<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Pengecekan Kondisi Lab - SMKN 6</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            color: #1f2937;
            margin: 0;
            padding: 12px;
        }
        .header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 9px;
            margin-bottom: 10px;
        }
        .header-title {
            font-size: 15.5px;
            font-weight: bold;
            color: #0d6efd;
            margin: 0 0 3px 0;
        }
        .header-sub {
            font-size: 10px;
            color: #4b5563;
            margin: 0;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 9px;
            font-size: 9px;
            color: #374151;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #dbeafe;
            padding: 7px 12px;
            margin-bottom: 12px;
            border-radius: 4px;
            font-size: 9.5px;
        }
        .summary-box span {
            margin-right: 18px;
            font-weight: bold;
        }
        .recap-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #0d6efd;
            margin: 0 0 6px 0;
        }
        table.recap-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.recap-table th {
            background-color: #1e40af;
            color: #ffffff;
            text-align: left;
            padding: 5px 7px;
            font-size: 9px;
            border: 1px solid #1e40af;
        }
        table.recap-table td {
            padding: 4px 7px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
        }
        .room-section {
            margin-bottom: 15px;
        }
        .room-header {
            background-color: #eff6ff;
            border-left: 4px solid #0d6efd;
            border-top: 1px solid #bfdbfe;
            border-right: 1px solid #bfdbfe;
            padding: 6px 10px;
            font-size: 10px;
            color: #1e3a8a;
            page-break-after: avoid;
        }
        .room-header-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }
        table.data-table th {
            background-color: #0d6efd;
            color: #ffffff;
            text-align: left;
            padding: 5px 7px;
            font-size: 9px;
            border: 1px solid #0d6efd;
        }
        table.data-table td {
            padding: 4px 7px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
            font-size: 9px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .thumb {
            width: 40px;
            height: 30px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-baik {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-perbaikan {
            background-color: #fef9c3;
            color: #854d0e;
        }
        .badge-rusak {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .footer {
            margin-top: 18px;
            width: 100%;
            font-size: 9.5px;
            page-break-inside: avoid;
        }
        .sign-table {
            width: 100%;
            text-align: center;
        }
        .sign-space {
            height: 48px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="header-title">
            {{ $selectedLokasi ? 'LAPORAN HASIL PENGECEKAN KONDISI LAB: ' . strtoupper($selectedLokasi) : 'LAPORAN HASIL PENGECEKAN KONDISI PERALATAN LAB' }}
        </h1>
        <p class="header-sub">SMKN 6 - Berita Acara Inspeksi Kelayakan & Kesiapan Perangkat Praktikum</p>
    </div>

    <table class="meta-table">
        <tr>
            <td>
                <strong>Petugas Pemeriksa:</strong> {{ Auth::user()->name }}
                @if(!empty($filters['kondisi']))
                    &nbsp;|&nbsp; <strong>Filter Status:</strong> {{ $filters['kondisi'] }}
                @endif
                @if(!empty($filters['search']))
                    &nbsp;|&nbsp; <strong>Kata Kunci:</strong> "{{ $filters['search'] }}"
                @endif
            </td>
            <td style="text-align: right;"><strong>Waktu Cetak:</strong> {{ now('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <div class="summary-box">
        <span>Total Ruangan: {{ $summary['rooms'] }} Lokasi</span>
        <span>Total Diperiksa: {{ $summary['total'] }} Unit</span>
        <span style="color: #166534;">Kondisi Baik: {{ $summary['good'] }}</span>
        <span style="color: #854d0e;">Perbaikan: {{ $summary['maintenance'] }}</span>
        <span style="color: #991b1b;">Rusak: {{ $summary['broken'] }}</span>
    </div>

    @if(!$selectedLokasi && $roomSummaries->count() > 0)
        <div class="recap-title">REKAPITULASI KELAYAKAN PER RUANGAN LABORATORIUM</div>
        <table class="recap-table">
            <thead>
                <tr>
                    <th style="width: 26px; text-align: center;">No</th>
                    <th>Nama Ruangan Lab</th>
                    <th>Lokasi Gedung / Lantai</th>
                    <th style="width: 75px; text-align: center;">Total Alat</th>
                    <th style="width: 65px; text-align: center;">Baik</th>
                    <th style="width: 75px; text-align: center;">Perbaikan</th>
                    <th style="width: 65px; text-align: center;">Rusak</th>
                    <th style="width: 85px; text-align: center;">Kesiapan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roomSummaries->values() as $idx => $recap)
                    <tr>
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td><strong>{{ $recap['nama_lokasi'] }}</strong></td>
                        <td>{{ $recap['lantai_gedung'] }}</td>
                        <td style="text-align: center;">{{ $recap['total'] }} Unit</td>
                        <td style="text-align: center; color: #166534; font-weight: bold;">{{ $recap['good'] }}</td>
                        <td style="text-align: center; color: #854d0e; font-weight: bold;">{{ $recap['maintenance'] }}</td>
                        <td style="text-align: center; color: #991b1b; font-weight: bold;">{{ $recap['broken'] }}</td>
                        <td style="text-align: center; font-weight: bold; color: #0d6efd;">{{ $recap['readiness'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @forelse($groupedEquipments as $namaLokasi => $items)
        @php
            $locMeta = $locationsInfo->get($namaLokasi);
            $roomGood = $items->where('kondisi', 'Baik')->count();
            $roomMaint = $items->where('kondisi', 'Perbaikan')->count();
            $roomBroken = $items->where('kondisi', 'Rusak')->count();
        @endphp
        <div class="room-section">
            <div class="room-header">
                <table class="room-header-table">
                    <tr>
                        <td>
                            <strong>RUANGAN: {{ strtoupper($namaLokasi) }}</strong>
                            @if($locMeta && $locMeta->lantai_gedung)
                                <span style="color: #334155; font-size: 9px;"> ({{ $locMeta->lantai_gedung }})</span>
                            @endif
                        </td>
                        <td style="text-align: right; font-size: 9px;">
                            <strong>Total: {{ $items->count() }} Unit</strong> &nbsp;|&nbsp;
                            <span style="color: #166534;"><strong>Baik: {{ $roomGood }}</strong></span> &nbsp;|&nbsp;
                            <span style="color: #854d0e;"><strong>Perbaikan: {{ $roomMaint }}</strong></span> &nbsp;|&nbsp;
                            <span style="color: #991b1b;"><strong>Rusak: {{ $roomBroken }}</strong></span>
                        </td>
                    </tr>
                </table>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 24px; text-align: center;">No</th>
                        <th style="width: 48px; text-align: center;">Foto</th>
                        <th style="width: 112px;">ID Alat</th>
                        <th>Nama Peralatan</th>
                        <th style="width: 110px;">Jenis</th>
                        <th style="width: 68px; text-align: center;">Kondisi</th>
                        <th style="width: 78px;">Last Check</th>
                        <th style="width: 105px;">Status Kelayakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $index => $item)
                        @php
                            $base64Image = null;
                            if ($item->gambar && !str_starts_with($item->gambar, 'http')) {
                                $filename = basename($item->gambar);
                                $fullPath = public_path('images/' . $filename);
                                if (file_exists($fullPath)) {
                                    $mimeType = mime_content_type($fullPath);
                                    $base64Image = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($fullPath));
                                }
                            }
                            $statusClass = match($item->kondisi) {
                                'Baik' => 'badge-baik',
                                'Perbaikan' => 'badge-perbaikan',
                                default => 'badge-rusak',
                            };
                            $kelayakanText = match($item->kondisi) {
                                'Baik' => 'Layak Digunakan',
                                'Perbaikan' => 'Perlu Servis',
                                default => 'Tidak Layak Pakai',
                            };
                        @endphp
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td style="text-align: center;">
                                @if($base64Image)
                                    <img src="{{ $base64Image }}" alt="{{ $item->id_alat }}" class="thumb">
                                @else
                                    <span style="color: #9ca3af; font-size: 8.5px;">-</span>
                                @endif
                            </td>
                            <td style="white-space: nowrap;"><strong>{{ $item->id_alat }}</strong></td>
                            <td>{{ $item->nama_alat }}</td>
                            <td>{{ $item->jenis }}</td>
                            <td style="text-align: center;">
                                <span class="badge {{ $statusClass }}">{{ $item->kondisi }}</span>
                            </td>
                            <td style="white-space: nowrap;">{{ $item->terakhir_pengecekan ? $item->terakhir_pengecekan->format('d M Y') : '-' }}</td>
                            <td>{{ $kelayakanText }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div style="text-align: center; padding: 20px; border: 1px solid #cbd5e1; color: #6b7280;">
            Tidak ada data hasil pengecekan peralatan pada ruangan yang dipilih.
        </div>
    @endforelse

    <div class="footer">
        <table class="sign-table">
            <tr>
                <td style="width: 50%;">
                    <div>Petugas Pemeriksa / Laboran,</div>
                    <div class="sign-space"></div>
                    <div><strong>( {{ Auth::user()->name }} )</strong></div>
                </td>
                <td style="width: 50%;">
                    <div>Mengetahui,</div>
                    <div><strong>Kepala Laboratorium SMKN 6</strong></div>
                    <div class="sign-space"></div>
                    <div>( ........................................ )</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>