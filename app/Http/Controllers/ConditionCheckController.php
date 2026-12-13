<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Location;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ConditionCheckController extends Controller
{
    public function index(Request $request)
    {
        $locations = Location::orderBy('nama_lokasi', 'asc')->get();
        $allEquipments = Equipment::all();

        $stats = [
            'total' => $allEquipments->count(),
            'good' => $allEquipments->where('kondisi', 'Baik')->count(),
            'maintenance' => $allEquipments->where('kondisi', 'Perbaikan')->count(),
            'broken' => $allEquipments->where('kondisi', 'Rusak')->count(),
        ];

        $roomCards = $locations->map(function ($loc) use ($allEquipments) {
            $items = $allEquipments->where('lokasi', $loc->nama_lokasi);

            return [
                'id' => $loc->id,
                'nama_lokasi' => $loc->nama_lokasi,
                'lantai_gedung' => $loc->lantai_gedung,
                'total' => $items->count(),
                'good' => $items->where('kondisi', 'Baik')->count(),
                'maintenance' => $items->where('kondisi', 'Perbaikan')->count(),
                'broken' => $items->where('kondisi', 'Rusak')->count(),
            ];
        });

        $selectedLokasi = $request->input('lokasi');
        $hasSelection = $request->filled('lokasi') || $request->filled('search') || $request->filled('kondisi');
        $activeLocationMeta = ($selectedLokasi && $selectedLokasi !== 'all')
            ? $locations->firstWhere('nama_lokasi', $selectedLokasi)
            : null;

        $equipments = null;
        if ($hasSelection) {
            $equipments = $this->buildFilteredQuery($request)
                ->orderBy('terakhir_pengecekan', 'desc')
                ->orderBy('updated_at', 'desc')
                ->orderBy('id', 'desc')
                ->paginate(5)
                ->withQueryString();
        }

        return view('admin.pages.cek_kondisi', compact(
            'locations',
            'roomCards',
            'stats',
            'selectedLokasi',
            'hasSelection',
            'activeLocationMeta',
            'equipments'
        ));
    }

    public function update(Request $request, $id)
    {
        $equipment = Equipment::findOrFail($id);

        $validated = $request->validate([
            'kondisi' => ['required', Rule::in(['Baik', 'Perbaikan', 'Rusak'])],
            'terakhir_pengecekan' => ['required', 'date'],
        ], [
            'kondisi.required' => 'Status kondisi wajib dipilih.',
            'kondisi.in' => 'Pilihan status kondisi tidak valid.',
            'terakhir_pengecekan.required' => 'Tanggal pengecekan wajib diisi.',
            'terakhir_pengecekan.date' => 'Format tanggal pengecekan tidak valid.',
        ]);

        $equipment->kondisi = $validated['kondisi'];
        $equipment->terakhir_pengecekan = $validated['terakhir_pengecekan'];
        $equipment->updated_at = now();
        $equipment->save();

        $redirectParams = [];
        if ($request->filled('lokasi')) {
            $redirectParams['lokasi'] = $request->input('lokasi');
        }
        if ($request->filled('search')) {
            $redirectParams['search'] = $request->input('search');
        }
        if ($request->filled('kondisi_filter')) {
            $redirectParams['kondisi'] = $request->input('kondisi_filter');
        }
        if ($request->filled('page')) {
            $redirectParams['page'] = $request->input('page');
        }

        return redirect()
            ->route('admin.cek_kondisi', $redirectParams)
            ->with('success', "Hasil pengecekan {$equipment->id_alat} ({$equipment->nama_alat}) diperbarui menjadi {$equipment->kondisi}!");
    }

    public function exportPdf(Request $request)
    {
        $equipments = $this->buildFilteredQuery($request)
            ->orderBy('lokasi', 'asc')
            ->orderBy('terakhir_pengecekan', 'desc')
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $rawLokasi = $request->input('lokasi');
        $selectedLokasi = ($rawLokasi && $rawLokasi !== 'all') ? $rawLokasi : null;
        $groupedEquipments = $equipments->groupBy('lokasi');
        $locationsInfo = Location::all()->keyBy('nama_lokasi');

        $roomSummaries = $groupedEquipments->map(function ($items, $namaLokasi) use ($locationsInfo) {
            $total = $items->count();
            $good = $items->where('kondisi', 'Baik')->count();
            $maintenance = $items->where('kondisi', 'Perbaikan')->count();
            $broken = $items->where('kondisi', 'Rusak')->count();
            $meta = $locationsInfo->get($namaLokasi);

            return [
                'nama_lokasi' => $namaLokasi,
                'lantai_gedung' => $meta ? $meta->lantai_gedung : '-',
                'total' => $total,
                'good' => $good,
                'maintenance' => $maintenance,
                'broken' => $broken,
                'readiness' => $total > 0 ? round(($good / $total) * 100) : 0,
            ];
        });

        $summary = [
            'total' => $equipments->count(),
            'rooms' => $groupedEquipments->count(),
            'good' => $equipments->where('kondisi', 'Baik')->count(),
            'maintenance' => $equipments->where('kondisi', 'Perbaikan')->count(),
            'broken' => $equipments->where('kondisi', 'Rusak')->count(),
        ];

        $filters = [
            'search' => $request->input('search'),
            'kondisi' => $request->input('kondisi'),
        ];

        $pdf = Pdf::loadView('admin.pages.cek_kondisi_pdf', compact(
            'groupedEquipments',
            'locationsInfo',
            'roomSummaries',
            'summary',
            'selectedLokasi',
            'filters'
        ))->setPaper('a4', 'landscape');

        $roomSlug = $selectedLokasi ? Str::slug($selectedLokasi) : 'semua-ruangan';
        $filename = 'Laporan-Cek-Kondisi-' . $roomSlug . '-' . now('Asia/Jakarta')->format('Ymd-His') . '.pdf';

        return $pdf->stream($filename);
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Equipment::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('id_alat', 'like', "%{$search}%")
                    ->orWhere('nama_alat', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('lokasi') && $request->input('lokasi') !== 'all') {
            $query->where('lokasi', $request->input('lokasi'));
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->input('kondisi'));
        }

        return $query;
    }
}