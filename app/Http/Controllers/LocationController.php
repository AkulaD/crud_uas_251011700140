<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_lokasi', 'like', "%{$search}%")
                    ->orWhere('lantai_gedung', 'like', "%{$search}%");
            });
        }

        $locations = $query
            ->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        $equipmentCounts = Equipment::selectRaw('lokasi, COUNT(*) as total')
            ->groupBy('lokasi')
            ->pluck('total', 'lokasi');

        return view('admin.pages.lokasi', compact('locations', 'equipmentCounts'));
    }

    public function create()
    {
        return redirect()->route('admin.lokasi');
    }

    public function show($id)
    {
        return redirect()->route('admin.lokasi');
    }

    public function edit($id)
    {
        return redirect()->route('admin.lokasi');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255', 'unique:locations,nama_lokasi'],
            'lantai_gedung' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_lokasi.required' => 'Nama ruangan lab wajib diisi.',
            'nama_lokasi.unique' => 'Nama ruangan lab tersebut sudah terdaftar.',
            'nama_lokasi.max' => 'Nama ruangan lab maksimal 255 karakter.',
            'lantai_gedung.max' => 'Keterangan gedung atau lantai maksimal 255 karakter.',
        ]);

        $location = Location::create([
            'nama_lokasi' => trim($validated['nama_lokasi']),
            'lantai_gedung' => isset($validated['lantai_gedung']) && trim($validated['lantai_gedung']) !== ''
                ? trim($validated['lantai_gedung'])
                : null,
        ]);

        return redirect()
            ->route('admin.lokasi')
            ->with('success', "Lokasi {$location->nama_lokasi} berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);

        $validated = $request->validate([
            'nama_lokasi' => [
                'required',
                'string',
                'max:255',
                Rule::unique('locations', 'nama_lokasi')->ignore($location->id),
            ],
            'lantai_gedung' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_lokasi.required' => 'Nama ruangan lab wajib diisi.',
            'nama_lokasi.unique' => 'Nama ruangan lab tersebut sudah digunakan ruangan lain.',
            'nama_lokasi.max' => 'Nama ruangan lab maksimal 255 karakter.',
            'lantai_gedung.max' => 'Keterangan gedung atau lantai maksimal 255 karakter.',
        ]);

        $oldNamaLokasi = $location->nama_lokasi;
        $newNamaLokasi = trim($validated['nama_lokasi']);
        $newLantaiGedung = isset($validated['lantai_gedung']) && trim($validated['lantai_gedung']) !== ''
            ? trim($validated['lantai_gedung'])
            : null;

        DB::transaction(function () use ($location, $oldNamaLokasi, $newNamaLokasi, $newLantaiGedung) {
            $location->nama_lokasi = $newNamaLokasi;
            $location->lantai_gedung = $newLantaiGedung;
            $location->updated_at = now();
            $location->save();

            if ($oldNamaLokasi !== $newNamaLokasi) {
                Equipment::where('lokasi', $oldNamaLokasi)->update([
                    'lokasi' => $newNamaLokasi,
                ]);
            }
        });

        return redirect()
            ->route('admin.lokasi')
            ->with('success', "Data lokasi {$newNamaLokasi} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $usedCount = Equipment::where('lokasi', $location->nama_lokasi)->count();

        if ($usedCount > 0) {
            return redirect()
                ->route('admin.lokasi')
                ->with('error', "Lokasi {$location->nama_lokasi} tidak dapat dihapus karena masih memiliki {$usedCount} unit peralatan terdaftar.");
        }

        $deletedName = $location->nama_lokasi;
        $location->delete();

        return redirect()
            ->route('admin.lokasi')
            ->with('success', "Lokasi {$deletedName} berhasil dihapus!");
    }
}