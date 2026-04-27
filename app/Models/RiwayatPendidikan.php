<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPendidikan extends Model
{
    protected $fillable = [
        'pegawai_id', 'jenis', // formal|pelatihan|sertifikasi
        'nama_institusi', 'jurusan', 'jenjang', 'tahun_lulus',
        'nomor_ijazah', 'keterangan',
    ];
    public function pegawai() { return $this->belongsTo(Pegawai::class); }
}
