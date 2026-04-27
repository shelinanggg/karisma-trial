<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ── Tabel master butir kegiatan (dikelola admin) ──────────────────────
        Schema::create('butir_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique()->nullable()->comment('Kode butir, contoh: I.A.1');
            $table->text('nama')->comment('Nama butir kegiatan');
            $table->string('satuan_hasil')->comment('Contoh: kegiatan, laporan, judul, jam');
            $table->enum('fungsional', ['Pustakawan', 'Arsiparis', 'Fungsional Umum', 'Semua'])
                  ->default('Semua');
            $table->decimal('angka_kredit', 8, 2)->default(0)
                  ->comment('Nilai angka kredit per satuan (khusus Pustakawan)');
            $table->text('keterangan_admin')->nullable()
                  ->comment('Penjelasan tambahan dari admin');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        // ── Tambah kolom baru ke tabel skp ───────────────────────────────────
        Schema::table('skp', function (Blueprint $table) {
            // FK ke master butir kegiatan
            $table->foreignId('butir_kegiatan_id')
                  ->nullable()
                  ->after('tahun')
                  ->constrained('butir_kegiatans')
                  ->nullOnDelete();

            // Uraian spesifik kegiatan yang dilakukan pegawai
            $table->text('uraian_kegiatan')
                  ->nullable()
                  ->after('butir_kegiatan_id')
                  ->comment('Uraian kegiatan spesifik yang dilakukan pegawai');

            // Keterangan tambahan
            $table->text('keterangan')
                  ->nullable()
                  ->after('uraian_kegiatan')
                  ->comment('Keterangan / catatan tambahan dari pegawai');
        });
    }

    public function down(): void
    {
        Schema::table('skp', function (Blueprint $table) {
            $table->dropForeign(['butir_kegiatan_id']);
            $table->dropColumn(['butir_kegiatan_id', 'uraian_kegiatan', 'keterangan']);
        });

        Schema::dropIfExists('butir_kegiatans');
    }
};
