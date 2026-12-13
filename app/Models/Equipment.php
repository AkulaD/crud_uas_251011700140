<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'id_alat',
        'gambar',
        'nama_alat',
        'jenis',
        'kondisi',
        'lokasi',
        'terakhir_pengecekan',
    ];

    protected function casts(): array
    {
        return [
            'terakhir_pengecekan' => 'date',
        ];
    }
}