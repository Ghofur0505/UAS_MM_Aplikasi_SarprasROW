<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute; // BARU
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = ['kategori_id', 'lokasi_penyimpanan_id', 'kode', 'nama', 'merek', 'deskripsi', 'foto', 'jumlah_total', 'jenis_pencatatan', 'jumlah_rusak', 'satuan', 'tanggal_perolehan', 'sumber_perolehan', 'aktif'];

    // BARU
    protected function foto(): Attribute
    {
        return Attribute::make(
            get: fn ($foto) => $foto ? url('/storage/barang/' . $foto) : null,
        );
    }
}