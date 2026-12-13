<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Location;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $stats = [
            'total' => Equipment::count(),
            'good' => Equipment::where('kondisi', 'Baik')->count(),
            'maintenance' => Equipment::where('kondisi', 'Perbaikan')->count(),
            'locations' => Location::count(),
        ];

        $latestEquipments = Equipment::orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        $icons = [
            'Perangkat Jaringan' => 'bi-router',
            'Perangkat Elektronik' => 'bi-lightning-charge',
            'Komputer & Server' => 'bi-pc-display',
            'Perangkat IoT' => 'bi-cpu',
            'Aksesori Jaringan' => 'bi-ethernet',
            'Perangkat Multimedia' => 'bi-projector',
        ];

        $categories = Equipment::selectRaw('jenis, COUNT(*) as count')
            ->groupBy('jenis')
            ->get()
            ->map(function ($item) use ($icons) {
                return [
                    'name' => $item->jenis,
                    'count' => $item->count,
                    'icon' => $icons[$item->jenis] ?? 'bi-tools',
                ];
            });

        $locations = Location::withCount('equipments')->get();

        return view('pages.home', compact('stats', 'latestEquipments', 'categories', 'locations'));
    }

    public function katalog(Request $request)
    {
        $query = Equipment::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                    ->orWhere('id_alat', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->lokasi);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $equipments = $query->latest()->paginate(9)->withQueryString();
        $locations = Location::withCount('equipments')->get();
        $categories = Equipment::select('jenis')->distinct()->pluck('jenis');
        $totalAll = Equipment::count();

        return view('pages.katalog', compact('equipments', 'locations', 'categories', 'totalAll'));
    }

    public function detail($id_alat)
    {
        $equipment = Equipment::where('id_alat', $id_alat)
            ->orWhere('id', $id_alat)
            ->firstOrFail();

        $locationDetail = Location::where('nama_lokasi', $equipment->lokasi)->first();

        $relatedEquipments = Equipment::where('jenis', $equipment->jenis)
            ->where('id', '!=', $equipment->id)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.katalog_detail', compact('equipment', 'locationDetail', 'relatedEquipments'));
    }
}