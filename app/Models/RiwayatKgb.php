<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatKgb extends Model
{
    protected $fillable = ['pegawai_id', 'tmt_kgb', 'gaji_pokok'];
    protected $casts = ['tmt_kgb' => 'date'];
    public function pegawai() { return $this->belongsTo(Pegawai::class); }
}
