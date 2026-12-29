<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasRuangan extends Model
{
    protected $table = 'fasilitas_ruangan';

    protected $fillable = ['ruangan_id', 'nama', 'jumlah'];
}
