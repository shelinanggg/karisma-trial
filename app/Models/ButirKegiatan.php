<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ButirKegiatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'satuan_hasil',
        'fungsional',        // Pustakawan|Arsiparis|Fungsional Umum|Semua
        'angka_kredit',
        'keterangan_admin',
        'is_active',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'angka_kredit' => 'decimal:2',
    ];

    public function skp()
    {
        return $this->hasMany(Skp::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUntukFungsional($query, string $fungsional)
    {
        return $query->where(function ($q) use ($fungsional) {
            $q->where('fungsional', 'Semua')
              ->orWhere('fungsional', $fungsional);
        });
    }
}
