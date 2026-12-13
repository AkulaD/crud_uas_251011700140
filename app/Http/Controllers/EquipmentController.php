<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Location;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    private array $allowedCategories = [
        'Perangkat Jaringan',
        'Perangkat Elektronik',
        'Komputer & Server',
        'Perangkat IoT',
        'Aksesori Jaringan',
        'Perangkat Multimedia',
    ];

    private array $allowedConditions = [
        'Baik',
        'Perbaikan',
        'Rusak',
    ];

    public function index(Request $request)
    {
        $equipments = $this->buildFilteredQuery($request)
            ->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $locations = Location::orderBy('nama_lokasi', 'asc')->get();
        $previewId = $this->generateUniqueEquipmentId();

        return view('admin.pages.data_lab', compact('equipments', 'locations', 'previewId'));
    }

    public function create()
    {
        return redirect()->route('admin.data_lab');
    }

    public function show($id)
    {
        return redirect()->route('admin.data_lab');
    }

    public function edit($id)
    {
        return redirect()->route('admin.data_lab');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100', Rule::in($this->allowedCategories)],
            'lokasi' => ['required', 'string', 'max:255'],
            'kondisi' => ['required', 'string', Rule::in($this->allowedConditions)],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $idAlat = $this->generateUniqueEquipmentId();
        $gambarValue = 'https://placehold.co/600x400/f8f9fa/0d6efd?text=' . urlencode($idAlat);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = $idAlat . '.' . $ext;
            $destination = public_path('images');

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $gambarValue = $filename;
        }

        $equipment = Equipment::create([
            'id_alat' => $idAlat,
            'nama_alat' => $validated['nama_alat'],
            'jenis' => $validated['jenis'],
            'lokasi' => $validated['lokasi'],
            'kondisi' => $validated['kondisi'],
            'terakhir_pengecekan' => now('Asia/Jakarta')->toDateString(),
            'gambar' => $gambarValue,
        ]);

        return redirect()
            ->route('admin.data_lab')
            ->with('success', "Data peralatan {$equipment->id_alat} berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $equipment = Equipment::findOrFail($id);

        $validated = $request->validate([
            'nama_alat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100', Rule::in($this->allowedCategories)],
            'lokasi' => ['required', 'string', 'max:255'],
            'kondisi' => ['required', 'string', Rule::in($this->allowedConditions)],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $filename = $equipment->gambar;

        if ($request->hasFile('gambar')) {
            $destination = public_path('images');

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            if ($equipment->gambar && !str_starts_with($equipment->gambar, 'http')) {
                $oldPath = $destination . DIRECTORY_SEPARATOR . basename($equipment->gambar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('gambar');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = $equipment->id_alat . '.' . $ext;
            $file->move($destination, $filename);
        }

        $updateData = [
            'nama_alat' => $validated['nama_alat'],
            'jenis' => $validated['jenis'],
            'lokasi' => $validated['lokasi'],
            'kondisi' => $validated['kondisi'],
            'gambar' => $filename,
        ];

        if ($equipment->kondisi !== $validated['kondisi']) {
            $updateData['terakhir_pengecekan'] = now('Asia/Jakarta')->toDateString();
        }

        $equipment->fill($updateData);
        $equipment->updated_at = now();
        $equipment->save();

        return redirect()
            ->route('admin.data_lab')
            ->with('success', "Data peralatan {$equipment->id_alat} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $equipment = Equipment::findOrFail($id);
        $idAlat = $equipment->id_alat;

        if ($equipment->gambar && !str_starts_with($equipment->gambar, 'http')) {
            $imagePath = public_path('images/' . basename($equipment->gambar));
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $equipment->delete();

        return redirect()
            ->route('admin.data_lab')
            ->with('success', "Data peralatan {$idAlat} berhasil dihapus!");
    }

    public function exportPdf(Request $request)
    {
        $equipments = $this->buildFilteredQuery($request)
            ->orderBy('lokasi', 'asc')
            ->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $groupedEquipments = $equipments->groupBy('lokasi');
        $locationsInfo = Location::all()->keyBy('nama_lokasi');

        $summary = [
            'total' => $equipments->count(),
            'rooms' => $groupedEquipments->count(),
            'good' => $equipments->where('kondisi', 'Baik')->count(),
            'maintenance' => $equipments->where('kondisi', 'Perbaikan')->count(),
            'broken' => $equipments->where('kondisi', 'Rusak')->count(),
        ];

        $pdf = Pdf::loadView('admin.pages.data_lab_pdf', compact('groupedEquipments', 'locationsInfo', 'summary'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Data-Inventaris-Per-Ruangan-SMKN6-' . now('Asia/Jakarta')->format('Ymd-His') . '.pdf');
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

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->input('lokasi'));
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->input('kondisi'));
        }

        return $query;
    }

    private function generateUniqueEquipmentId(): string
    {
        do {
            $candidate = 'ALT-' . now('Asia/Jakarta')->format('dmY') . random_int(10000, 99999);
        } while (Equipment::where('id_alat', $candidate)->exists());

        return $candidate;
    }
}