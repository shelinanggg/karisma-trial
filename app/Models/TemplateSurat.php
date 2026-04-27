<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateSurat extends Model
{
    protected $fillable = [
        'nama', 'jenis', 'nama_file', 'path_file', 'ukuran', 'keterangan', 'uploaded_by',
    ];

    public function uploadedBy() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
