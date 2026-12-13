<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Peralatan Lab Per Ruangan - SMKN 6</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10.5px;
            color: #1f2937;
            margin: 0;
            padding: 14px;
        }
        .header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .header-title {
            font-size: 16px;
            font-weight: bold;
            color: #0d6efd;
            margin: 0 0 3px 0;
        }
        .header-sub {
            font-size: 10.5px;
            color: #4b5563;
            margin: 0;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 10px;
            font-size: 9.5px;
            color: #374151;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 7px 12px;
            margin-bottom: 14px;
            border-radius: 4px;
            font-size: 9.5px;
        }
        .summary-box span {
            margin-right: 18px;
            font-weight: bold;
        }
        .room-section {
            margin-bottom: 18px;
            page-break-inside: avoid;
        }
        .room-header {
            background-color: #eff6ff;
            border-left: 4px solid #0d6efd;
            border-top: 1px solid #bfdbfe;
            border-right: 1px solid #bfdbfe;
            padding: 7px 10px;
            font-size: 10.5px;
            color: #1e3a8a;
        }
        .room-header-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table th {
            background-color: #0d6efd;
            color: #ffffff;
            text-align: left;
            padding: 6px 7px;
            font-size: 9.5px;
            border: 1px solid #0d6efd;
        }
        table.data-table td {
            padding: 5px 7px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
            font-size: 9.5px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .thumb {
            width: 44px;
            height: 33px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 8.5px;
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
        .sign-box {
            width: 220px;
            float: right;
            text-align: center;
        }
        .sign-space {
            height: 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="header-title">LAPORAN INVENTARIS PERALATAN LABORATORIUM PER RUANGAN</h1>
        <p class="header-sub">SMKN 6 - Daftar Master Aset & Perangkat Praktikum Terkelompok Berdasarkan Lokasi</p>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Dicetak Oleh:</strong> {{ Auth::user()->name }}</td>
            <td style="text-align: right;"><strong>Tanggal Cetak:</strong> {{ now('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <div class="summary-box">
        <span>Total Ruangan: {{ $summary['rooms'] }} Lokasi</span>
        <span>Total Perangkat: {{ $summary['total'] }} Unit</span>
        <span style="color: #166534;">Baik: {{ $summary['good'] }}</span>
        <span style="color: #854d0e;">Perbaikan: {{ $summary['maintenance'] }}</span>
        <span style="color: #991b1b;">Rusak: {{ $summary['broken'] }}</span>
    </div>

    @forelse($groupedEquipments as $namaLokasi => $items)
        @php
            $locMeta = $locationsInfo->get($namaLokasi);
        @endphp
        <div class="room-section">
            <div class="room-header">
                <table class="room-header-table">
                    <tr>
                        <td>
                            <strong>RUANGAN: {{ strtoupper($namaLokasi) }}</strong>
                            @if($locMeta && $locMeta->lantai_gedung)
                                <span style="color: #475569; font-size: 9.5px;"> ({{ $locMeta->lantai_gedung }})</span>
                            @endif
                        </td>
                        <td style="text-align: right; font-weight: bold;">
                            Jumlah Aset: {{ $items->count() }} Unit
                        </td>
                    </tr>
                </table>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 26px; text-align: center;">No</th>
                        <th style="width: 54px; text-align: center;">Foto</th>
                        <th style="width: 118px;">ID Alat</th>
                        <th>Nama Peralatan</th>
                        <th style="width: 120px;">Kategori Jenis</th>
                        <th style="width: 72px; text-align: center;">Kondisi</th>
                        <th style="width: 105px;">Dibuat Pada</th>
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
                        @endphp
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td style="text-align: center;">
                                @if($base64Image)
                                    <img src="{{ $base64Image }}" alt="{{ $item->id_alat }}" class="thumb">
                                @else
                                    <span style="color: #9ca3af; font-size: 9px;">-</span>
                                @endif
                            </td>
                            <td style="white-space: nowrap;"><strong>{{ $item->id_alat }}</strong></td>
                            <td>{{ $item->nama_alat }}</td>
                            <td>{{ $item->jenis }}</td>
                            <td style="text-align: center;">
                                <span class="badge {{ $statusClass }}">{{ $item->kondisi }}</span>
                            </td>
                            <td style="white-space: nowrap;">{{ $item->created_at ? $item->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div style="text-align: center; padding: 20px; border: 1px solid #cbd5e1; color: #6b7280;">
            Tidak ada data peralatan laboratorium yang tersedia.
        </div>
    @endforelse

    <div class="footer">
        <div class="sign-box">
            <div>Mengetahui,</div>
            <div><strong>Kepala Laboratorium SMKN 6</strong></div>
            <div class="sign-space"></div>
            <div>( ........................................ )</div>
        </div>
    </div>
</body>
</html>