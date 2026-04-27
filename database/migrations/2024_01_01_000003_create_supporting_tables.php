<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('riwayat_jabatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->string('jabatan');
            $table->string('unit_kerja')->nullable();
            $table->date('tmt_jabatan')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_kepangkatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->string('pangkat');
            $table->string('golongan')->nullable();
            $table->date('tmt_kepangkatan')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_kgbs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->date('tmt_kgb');
            $table->decimal('gaji_pokok', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_pendidikans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->enum('jenis', ['formal', 'pelatihan', 'sertifikasi'])->default('formal');
            $table->string('nama_institusi')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('jenjang')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->string('nomor_ijazah')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('dokumen_pegawais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->string('jenis_dokumen');
            $table->string('nama_file');
            $table->string('path_file');
            $table->unsignedBigInteger('ukuran')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pegawais');
        Schema::dropIfExists('riwayat_pendidikans');
        Schema::dropIfExists('riwayat_kgbs');
        Schema::dropIfExists('riwayat_kepangkatans');
        Schema::dropIfExists('riwayat_jabatans');
    }
};
