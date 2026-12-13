<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConditionCheckController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserController;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/katalog', [PublicController::class, 'katalog'])->name('katalog');
Route::get('/katalog/{id_alat}', [PublicController::class, 'detail'])->name('katalog.detail');
Route::view('/panduan', 'pages.panduan')->name('panduan');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/home', function () {
        $allEquipments = Equipment::all();
        $allLocations = Location::orderBy('nama_lokasi', 'asc')->get();

        $stats = [
            'total' => $allEquipments->count(),
            'good' => $allEquipments->where('kondisi', 'Baik')->count(),
            'maintenance' => $allEquipments->where('kondisi', 'Perbaikan')->count(),
            'broken' => $allEquipments->where('kondisi', 'Rusak')->count(),
            'locations' => $allLocations->count(),
            'users' => User::count(),
        ];

        $roomSummaries = $allLocations->map(function ($loc) use ($allEquipments) {
            $items = $allEquipments->where('lokasi', $loc->nama_lokasi);
            $total = $items->count();
            $good = $items->where('kondisi', 'Baik')->count();

            return [
                'nama_lokasi' => $loc->nama_lokasi,
                'lantai_gedung' => $loc->lantai_gedung,
                'total' => $total,
                'good' => $good,
                'maintenance' => $items->where('kondisi', 'Perbaikan')->count(),
                'broken' => $items->where('kondisi', 'Rusak')->count(),
                'readiness' => $total > 0 ? round(($good / $total) * 100) : 0,
            ];
        });

        $categorySummaries = $allEquipments
            ->groupBy('jenis')
            ->map(fn ($items, $jenis) => [
                'jenis' => $jenis,
                'total' => $items->count(),
            ])
            ->sortByDesc('total')
            ->values();

        $latestEquipments = Equipment::orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $attentionEquipments = Equipment::whereIn('kondisi', ['Perbaikan', 'Rusak'])
            ->orderBy('terakhir_pengecekan', 'desc')
            ->take(5)
            ->get();

        return view('admin.pages.home', compact(
            'stats',
            'roomSummaries',
            'categorySummaries',
            'latestEquipments',
            'attentionEquipments'
        ));
    })->name('home');

    Route::get('/data-lab', [EquipmentController::class, 'index'])->name('data_lab');
    Route::post('/data-lab', [EquipmentController::class, 'store'])->name('data_lab.store');
    Route::put('/data-lab/{id}', [EquipmentController::class, 'update'])->name('data_lab.update');
    Route::delete('/data-lab/{id}', [EquipmentController::class, 'destroy'])->name('data_lab.destroy');
    Route::get('/pdf', [EquipmentController::class, 'exportPdf'])->name('pdf');

    Route::get('/cek-kondisi', [ConditionCheckController::class, 'index'])->name('cek_kondisi');
    Route::put('/cek-kondisi/{id}', [ConditionCheckController::class, 'update'])->name('cek_kondisi.update');
    Route::get('/cek-kondisi/pdf', [ConditionCheckController::class, 'exportPdf'])->name('cek_kondisi.pdf');

    Route::get('/lokasi', [LocationController::class, 'index'])->name('lokasi');
    Route::post('/lokasi', [LocationController::class, 'store'])->name('lokasi.store');
    Route::put('/lokasi/{id}', [LocationController::class, 'update'])->name('lokasi.update');
    Route::delete('/lokasi/{id}', [LocationController::class, 'destroy'])->name('lokasi.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});