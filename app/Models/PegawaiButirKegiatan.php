<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PegawaiButirKegiatan extends Model
{
    protected $table = 'pegawai_butir_kegiatan';

    protected $fillable = [
        'pegawai_id', 'butir_kegiatan_id', 'tahun', 'target_default', 'catatan',
    ];

    public function pegawai()      { return $this->belongsTo(Pegawai::class); }
    public function butirKegiatan(){ return $this->belongsTo(ButirKegiatan::class); }
}
