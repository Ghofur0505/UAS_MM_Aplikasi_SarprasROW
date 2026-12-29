<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiPenyimpanan extends Model
{
    protected $table = 'lokasi_penyimpanan';

    protected $fillable = ['gedung_id', 'kode', 'nama', 'lantai', 'penanggung_jawab', 'aktif'];

    // BARU
    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }

    // BARU
    public function barang()
    {
        return $this->hasMany(Barang::class);
    }
}
