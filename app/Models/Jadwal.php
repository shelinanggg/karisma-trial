<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'pegawai_id', 'tanggal', 'jenis_shift', // pagi|siang|malam|sabtu|jumat
        'jam_mulai', 'jam_selesai', 'keterangan', 'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
