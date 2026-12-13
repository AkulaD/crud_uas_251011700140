<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'admin@lab.com',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'username' => 'petugas',
            'email' => 'petugas@lab.com',
            'password' => Hash::make('admin123'),
        ]);

        $locations = [
            ['nama_lokasi' => 'Lab Jaringan Komputer', 'lantai_gedung' => 'Lantai 2, Gedung A'],
            ['nama_lokasi' => 'Lab Rekayasa Perangkat Lunak', 'lantai_gedung' => 'Lantai 2, Gedung A'],
            ['nama_lokasi' => 'Lab Elektronika & IoT', 'lantai_gedung' => 'Lantai 3, Gedung B'],
            ['nama_lokasi' => 'Ruang Server & Infrastruktur', 'lantai_gedung' => 'Lantai 1, Gedung A'],
        ];

        foreach ($locations as $loc) {
            Location::create($loc);
        }

        $equipments = [
            [
                'id_alat' => 'ALT-001',
                'gambar' => 'ALT-001.png',
                'nama_alat' => 'Router MikroTik RB4011iGS+',
                'jenis' => 'Perangkat Jaringan',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Jaringan Komputer',
                'terakhir_pengecekan' => '2026-12-01',
            ],
            [
                'id_alat' => 'ALT-002',
                'gambar' => 'ALT-002.png',
                'nama_alat' => 'PROLINK UPS KOMPUTER 600 VA 600VA',
                'jenis' => 'Perangkat Elektronik',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Elektronika & IoT',
                'terakhir_pengecekan' => '2026-12-03',
            ],
            [
                'id_alat' => 'ALT-003',
                'gambar' => 'ALT-003.png',
                'nama_alat' => 'Switch Manageable Cisco Catalyst 2960',
                'jenis' => 'Perangkat Jaringan',
                'kondisi' => 'Perbaikan',
                'lokasi' => 'Lab Jaringan Komputer',
                'terakhir_pengecekan' => '2026-12-05',
            ],
            [
                'id_alat' => 'ALT-004',
                'gambar' => 'ALT-004.png',
                'nama_alat' => 'Server Rack Dell PowerEdge R740',
                'jenis' => 'Komputer & Server',
                'kondisi' => 'Baik',
                'lokasi' => 'Ruang Server & Infrastruktur',
                'terakhir_pengecekan' => '2026-12-08',
            ],
            [
                'id_alat' => 'ALT-005',
                'gambar' => 'ALT-005.png',
                'nama_alat' => 'Paket Mikrokontroler Arduino Mega 2560',
                'jenis' => 'Perangkat IoT',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Elektronika & IoT',
                'terakhir_pengecekan' => '2026-12-10',
            ],
            [
                'id_alat' => 'ALT-006',
                'gambar' => 'ALT-006.png',
                'nama_alat' => 'LAN Tester & Crimping Tool Kit RJ45',
                'jenis' => 'Aksesori Jaringan',
                'kondisi' => 'Rusak',
                'lokasi' => 'Lab Rekayasa Perangkat Lunak',
                'terakhir_pengecekan' => '2026-12-11',
            ],
            [
                'id_alat' => 'ALT-007',
                'gambar' => 'ALT-007.png',
                'nama_alat' => 'Proyektor Epson EB-X51 XGA 3800 Lumens',
                'jenis' => 'Perangkat Multimedia',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Rekayasa Perangkat Lunak',
                'terakhir_pengecekan' => '2026-12-11',
            ],
            [
                'id_alat' => 'ALT-008',
                'gambar' => 'ALT-008.png',
                'nama_alat' => 'PC Workstation Intel Core i7 Gen 13',
                'jenis' => 'Komputer & Server',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Rekayasa Perangkat Lunak',
                'terakhir_pengecekan' => '2026-12-12',
            ],
            [
                'id_alat' => 'ALT-009',
                'gambar' => 'ALT-009.png',
                'nama_alat' => 'Digital Multimeter Fluke 117 True-RMS',
                'jenis' => 'Perangkat Elektronik',
                'kondisi' => 'Baik',
                'lokasi' => 'Lab Elektronika & IoT',
                'terakhir_pengecekan' => '2026-12-12',
            ],
            [
                'id_alat' => 'ALT-010',
                'gambar' => 'ALT-010.png',
                'nama_alat' => 'Smart TV Interactive Display 65 Inch',
                'jenis' => 'Perangkat Multimedia',
                'kondisi' => 'Perbaikan',
                'lokasi' => 'Ruang Server & Infrastruktur',
                'terakhir_pengecekan' => '2026-12-13',
            ],
        ];

        foreach ($equipments as $item) {
            Equipment::create($item);
        }
    }
}