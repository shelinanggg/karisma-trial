<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPegawai extends Model
{
    protected $fillable = [
        'pegawai_id', 'jenis_dokumen', 'nama_file',
        'path_file', 'ukuran', 'uploaded_by',
    ];
    public function pegawai() { return $this->belongsTo(Pegawai::class); }
    public function uploadedBy() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
