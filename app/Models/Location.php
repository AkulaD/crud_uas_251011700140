<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'nama_lokasi',
        'lantai_gedung',
    ];

    public function equipments()
    {
        return $this->hasMany(Equipment::class, 'lokasi', 'nama_lokasi');
    }
}