<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatKepangkatan extends Model
{
    protected $fillable = ['pegawai_id', 'pangkat', 'golongan', 'tmt_kepangkatan', 'unit_kerja'];
    protected $casts = ['tmt_kepangkatan' => 'date'];
    public function pegawai() { return $this->belongsTo(Pegawai::class); }
}
