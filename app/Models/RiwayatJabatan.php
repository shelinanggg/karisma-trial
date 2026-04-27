<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatJabatan extends Model
{
    protected $fillable = ['pegawai_id', 'jabatan', 'unit_kerja', 'tmt_jabatan'];
    protected $casts = ['tmt_jabatan' => 'date'];
    public function pegawai() { return $this->belongsTo(Pegawai::class); }
}
