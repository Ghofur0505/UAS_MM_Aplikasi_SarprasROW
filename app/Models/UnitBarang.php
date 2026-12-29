<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitBarang extends Model
{
    protected $table = 'unit_barang';

    protected $fillable = ['barang_id', 'kode_unit', 'nomor_seri', 'kondisi', 'status'];
}
