<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenugasanAkademik extends Model
{
    protected $fillable = [
        'pegawai_id', 'jenis', // library_class|narasumber|akreditasi|konsultasi|surat_tugas
        'judul', 'keterangan', 'tanggal_pelaksanaan',
        'nama_institusi', 'nama_pengguna', 'nim_nip',
        'kategori_konsultasi', 'path_surat', 'created_by',
    ];

    protected $casts = [
        'tanggal_pelaksanaan' => 'date',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}
