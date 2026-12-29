<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = ['gedung_id', 'kode', 'nama', 'jenis', 'lantai', 'kapasitas', 'foto', 'aktif'];

    protected function foto(): Attribute
    {
        return Attribute::make(
            get: fn ($foto) => $foto ? url('/storage/ruangan/' . $foto) : null,
        );
    }
}