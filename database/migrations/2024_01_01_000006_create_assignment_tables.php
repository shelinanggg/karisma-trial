<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Pimpinan membawahi pegawai tertentu
        Schema::create('pimpinan_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pimpinan_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['pimpinan_id', 'pegawai_id']);
        });

        // Penugasan butir kegiatan per pegawai (oleh admin)
        Schema::create('pegawai_butir_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->foreignId('butir_kegiatan_id')->constrained('butir_kegiatans')->cascadeOnDelete();
            $table->year('tahun');
            $table->decimal('target_default', 10, 2)->default(0)->comment('Saran target dari admin');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->unique(['pegawai_id', 'butir_kegiatan_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai_butir_kegiatan');
        Schema::dropIfExists('pimpinan_pegawai');
    }
};
